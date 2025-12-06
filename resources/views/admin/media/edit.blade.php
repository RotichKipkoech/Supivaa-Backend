@extends('layouts.admin')

@section('title', 'Edit Media')
@section('page-title', 'Edit Media')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <img src="{{ $media->url }}" class="card-img-top" alt="{{ $media->alt_text }}">
            <div class="card-body">
                <p><strong>Filename:</strong> {{ $media->original_filename }}</p>
                <p><strong>Size:</strong> {{ number_format($media->size / 1024, 2) }} KB</p>
                <p><strong>Type:</strong> {{ $media->mime_type }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.media.update', $media->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Alt Text</label>
                        <input type="text" name="alt_text" class="form-control" value="{{ old('alt_text', $media->alt_text) }}">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.media.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection