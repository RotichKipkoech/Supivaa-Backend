@extends('layouts.admin')

@section('title', 'Media Library')
@section('page-title', 'Media Library')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Media Files</h2>
    <a href="{{ route('admin.media.create') }}" class="btn btn-primary">+ Upload Media</a>
</div>

<div class="row">
    @forelse($media as $item)
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            @if($item->url)
                <img src="{{ $item->url }}" class="card-img-top" alt="{{ $item->alt_text }}" style="height: 200px; object-fit: cover;">
            @else
                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                    <span class="text-white">No Image</span>
                </div>
            @endif
            <div class="card-body">
                <p class="card-text small mb-1"><strong>{{ $item->original_filename }}</strong></p>
                <p class="card-text small text-muted mb-2">{{ number_format($item->size / 1024, 2) }} KB</p>
                @if($item->alt_text)
                    <p class="card-text small text-muted mb-2">Alt: {{ Str::limit($item->alt_text, 30) }}</p>
                @endif
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.media.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.media.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this media? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">
            <h4>No media files yet</h4>
            <p>Upload your first image to get started!</p>
            <a href="{{ route('admin.media.create') }}" class="btn btn-primary">Upload Media</a>
        </div>
    </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $media->links() }}
</div>
@endsection