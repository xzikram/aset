<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetDocumentController extends Controller
{
    /**
     * Store a newly created document in storage.
     */
    public function store(Request $request, Asset $asset)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:invoice,manual,certificate,warranty,other',
            'document' => 'required|file|max:10240', // 10MB max
            'description' => 'nullable|string|max:1000',
        ]);

        $file = $request->file('document');
        $fileName = $file->getClientOriginalName();
        $fileType = $file->getClientMimeType();
        $fileSize = $file->getSize();

        // Store file in private or public storage? 
        // Hospital docs usually private, but for simplicity let's use 'public' disk for now if simple, 
        // OR 'local' if we want security. 
        // Let's use 'public' disk inside a subfolder 'asset-documents' for easier serving via symlink roughly, 
        // BUT for a "PRO" system, we'd want controlled access.
        // Let's stick to standard `Storage::putFile`.

        $path = $file->store('asset-documents', 'public');

        $asset->documents()->create([
            'title' => $request->title,
            'type' => $request->type,
            'file_path' => $path,
            'file_name' => $fileName,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'description' => $request->description,
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    /**
     * Remove the specified document from storage.
     */
    public function destroy(AssetDocument $document)
    {
        // Delete file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }

    /**
     * Download the specified document.
     */
    public function download(AssetDocument $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            return response()->download(storage_path('app/public/' . $document->file_path), $document->file_name);
        }

        return back()->with('error', 'File not found.');
    }

    /**
     * View the specified document inline.
     */
    public function view(AssetDocument $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            return response()->file(storage_path('app/public/' . $document->file_path));
        }

        return back()->with('error', 'File not found.');
    }
}
