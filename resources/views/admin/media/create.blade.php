@extends('layouts.admin')

@section('title', 'Upload Media')
@section('page-title', 'Upload New Media')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Select Image *</label>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" required accept="image/*">
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alt Text</label>
                <input type="text" name="alt_text" class="form-control" value="{{ old('alt_text') }}" placeholder="Descriptive text for accessibility">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Upload</button>
                <a href="{{ route('admin.media.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection