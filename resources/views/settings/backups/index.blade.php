@extends('layouts.admin')

@section('title', 'Database Backups')
@section('header', 'Database Backups')
@section('subheader', 'Create and restore system backups')

@section('content')
    <div class="space-y-6">
        <!-- Action Card -->
        <div
            class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Create New Backup</h3>
                <p class="text-sm text-gray-500">Generate a full SQL dump of the database. This may take a few seconds.</p>
            </div>
            <form action="{{ route('backups.store') }}" method="POST">
                @csrf
                <button type="submit"
                    class="btn bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg flex items-center shadow-lg shadow-sky-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Generate Backup
                </button>
            </form>
        </div>

        <!-- Warning Card -->
        <div class="bg-amber-50 border-1 border-amber-200 p-4 rounded-xl flex items-start">
            <svg class="w-6 h-6 text-amber-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <h4 class="text-amber-800 font-bold">Caution: Restore functionality</h4>
                <p class="text-sm text-amber-700 mt-1">
                    Restoring a backup will <strong>overwrite the current database</strong> completely. Recent data created
                    after the backup date will be lost. Ensure you have a fresh backup before restoring an older one.
                </p>
            </div>
        </div>

        <!-- Backups List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700">
                        <tr>
                            <th class="px-6 py-3">Filename</th>
                            <th class="px-6 py-3">Size</th>
                            <th class="px-6 py-3">Created At</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($backups as $backup)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $backup['name'] }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $backup['size'] }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $backup['created_at']->format('d M Y, H:i:s') }}
                                    <span class="text-xs text-gray-400">({{ $backup['created_at']->diffForHumans() }})</span>
                                </td>
                                <td class="px-6 py-4 text-right flex justify-end gap-3">
                                    <!-- Download -->
                                    <a href="{{ route('backups.download', $backup['name']) }}"
                                        class="text-sky-600 hover:text-sky-800 font-medium">Download</a>

                                    <!-- Restore (Admin Only) -->
                                    <form action="{{ route('backups.restore') }}" method="POST"
                                        onsubmit="return confirm('CRITICAL WARNING: This will overwrite the database. Are you absolutely sure?');">
                                        @csrf
                                        <input type="hidden" name="filename" value="{{ $backup['name'] }}">
                                        <button type="submit"
                                            class="text-amber-600 hover:text-amber-800 font-medium">Restore</button>
                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('backups.destroy', $backup['name']) }}" method="POST"
                                        onsubmit="return confirm('Delete this backup file?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No backups found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection