<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::latest()->paginate(20);
        return view('admin.media.index', compact('media'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:5120', // 5MB max
            'alt_text' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('media', $filename, 'public');

        Media::create([
            'filename' => $filename,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'path' => $path,
            'size' => $file->getSize(),
            'alt_text' => $request->alt_text,
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Media uploaded successfully!');
    }

    public function edit(Media $media)
    {
        return view('admin.media.edit', compact('media'));
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'alt_text' => 'nullable|string',
        ]);

        $media->update($validated);

        return redirect()->route('admin.media.index')->with('success', 'Media updated successfully!');
    }

    public function destroy(Media $media)
{
    // Log the media BEFORE deletion
    \Log::info('=== STARTING DELETE ===');
    \Log::info('Media ID to delete: ' . $media->id);
    \Log::info('Media path: ' . $media->path);
    
    // Check the media exists in DB
    $existsBefore = Media::where('id', $media->id)->exists();
    \Log::info('Media exists in DB before delete: ' . ($existsBefore ? 'YES' : 'NO'));
    
    // Delete file if exists
    if ($media->path && Storage::disk('public')->exists($media->path)) {
        Storage::disk('public')->delete($media->path);
        \Log::info('File deleted from storage');
    } else {
        \Log::info('No file to delete or file does not exist');
    }
    
    // Delete the database record
    $deleteResult = $media->delete();
    \Log::info('Delete result: ' . ($deleteResult ? 'SUCCESS' : 'FAILED'));
    
    // Check if it still exists
    $existsAfter = Media::where('id', $media->id)->exists();
    \Log::info('Media exists in DB after delete: ' . ($existsAfter ? 'YES (PROBLEM!)' : 'NO (Good)'));
    
    // Count total media
    $totalMedia = Media::count();
    \Log::info('Total media count after delete: ' . $totalMedia);
    \Log::info('=== DELETE COMPLETE ===');
    
    return redirect()->route('admin.media.index')->with('success', 'Media deleted successfully!');
}
}