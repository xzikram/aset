<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function index()
    {
        $this->authorize('view-master-data'); // Or a specific 'manage-backups' permission if we added one. Admin only.

        $disk = Storage::disk('local');
        $files = $disk->files('backups');
        $backups = [];

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                $backups[] = [
                    'path' => $file,
                    'name' => basename($file),
                    'size' => $this->formatSize($disk->size($file)),
                    'created_at' => Carbon::createFromTimestamp($disk->lastModified($file)),
                ];
            }
        }

        // Sort by newest
        usort($backups, fn($a, $b) => $b['created_at'] <=> $a['created_at']);

        return view('settings.backups.index', compact('backups'));
    }

    private function getBinaryPath($binary)
    {
        // 1. Try config if set (good for custom deployments)
        if (config("database.connections.mysql.{$binary}_path")) {
            return config("database.connections.mysql.{$binary}_path");
        }

        // 2. Check common Laragon path (Dynamic check)
        $laragonPath = 'C:/laragon/bin/mysql';
        if (is_dir($laragonPath)) {
            $dirs = scandir($laragonPath);
            foreach ($dirs as $dir) {
                if (strpos($dir, 'mysql-') === 0 && is_dir($laragonPath . '/' . $dir . '/bin')) {
                    $fullPath = $laragonPath . '/' . $dir . '/bin/' . $binary . '.exe';
                    if (file_exists($fullPath)) {
                        return $fullPath; // Return RAW path, Process handles escaping
                    }
                }
            }
        }

        // 3. Fallback to global command
        return $binary;
    }

    public function store()
    {
        $this->authorize('manage-master-data');

        // Ensure directory exists
        if (!Storage::disk('local')->exists('backups')) {
            Storage::disk('local')->makeDirectory('backups');
        }

        $filename = 'backup-' . Carbon::now()->format('Y-m-d-H-i-s') . '.sql';
        $path = storage_path('app/backups/' . $filename);

        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $database = config('database.connections.mysql.database');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');

        $mysqldump = $this->getBinaryPath('mysqldump');

        // Build arguments array for Process
        $args = [
            $mysqldump,
            "--user={$username}",
            "--host={$host}",
            "--port={$port}",
            "--column-statistics=0", // MySQL 8 fix
            $database
        ];

        if (!empty($password)) {
            // Unshift password after user to keep order roughly standard
            array_splice($args, 2, 0, "--password={$password}");
        }

        try {
            $process = new Process($args);
            $process->setTimeout(120); // 2 minutes max
            $process->mustRun();

            // Success - write output to file
            file_put_contents($path, $process->getOutput());

            // Verify file size
            if (filesize($path) > 0) {
                return back()->with('success', 'Backup created successfully: ' . $filename);
            } else {
                return back()->with('error', 'Backup file created but is empty.');
            }

        } catch (ProcessFailedException $exception) {
            return back()->with('error', 'Backup failed: ' . $exception->getMessage());
        } catch (\Exception $e) {
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $this->authorize('manage-master-data');
        if (!Storage::disk('local')->exists('backups/' . $filename)) {
            return back()->with('error', 'File not found');
        }
        return Storage::disk('local')->download('backups/' . $filename);
    }

    public function destroy($filename)
    {
        $this->authorize('manage-master-data');
        if (Storage::disk('local')->exists('backups/' . $filename)) {
            Storage::disk('local')->delete('backups/' . $filename);
            return back()->with('success', 'Backup deleted.');
        }
        return back()->with('error', 'File not found');
    }

    public function restore(Request $request)
    {
        $this->authorize('manage-master-data');

        $filename = $request->filename;
        if (!Storage::disk('local')->exists('backups/' . $filename)) {
            return back()->with('error', 'File not found');
        }

        $path = storage_path('app/backups/' . $filename);

        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $database = config('database.connections.mysql.database');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');

        $mysql = $this->getBinaryPath('mysql');

        $args = [
            $mysql,
            "--user={$username}",
            "--host={$host}",
            "--port={$port}",
            $database
        ];

        if (!empty($password)) {
            array_splice($args, 2, 0, "--password={$password}");
        }

        try {
            $process = new Process($args);
            $process->setTimeout(300); // 5 minutes for restore

            // Pass SQL content as input stream
            $process->setInput(file_get_contents($path));

            $process->mustRun();

            return back()->with('success', 'Database restored successfully.');

        } catch (ProcessFailedException $exception) {
            return back()->with('error', 'Restore failed: ' . $exception->getMessage());
        } catch (\Exception $e) {
            return back()->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    private function formatSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
