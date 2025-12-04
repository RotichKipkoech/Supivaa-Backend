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
        <div class="card">
            <img src="{{ $item->url }}" class="card-img-top" alt="{{ $item->alt_text }}" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <p class="card-text small">{{ $item->original_filename }}</p>
                <p class="card-text small text-muted">{{ number_format($item->size / 1024, 2) }} KB</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.media.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.media.destroy', $item) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this media?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">No media files yet. Upload your first image!</div>
    </div>
    @endforelse
</div>

<div class="d-flex justify-content-center">
    {{ $media->links() }}
</div>
@endsection