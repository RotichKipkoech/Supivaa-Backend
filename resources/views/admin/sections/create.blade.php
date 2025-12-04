@extends('layouts.admin')

@section('title', 'Create Section')
@section('page-title', 'Create New Section')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.pages.sections.store', $page) }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Section Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Section Type *</label>
                <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                    <option value="">Select Type</option>
                    <option value="hero" {{ old('type') == 'hero' ? 'selected' : '' }}>Hero</option>
                    <option value="card_grid" {{ old('type') == 'card_grid' ? 'selected' : '' }}>Card Grid</option>
                    <option value="text_block" {{ old('type') == 'text_block' ? 'selected' : '' }}>Text Block</option>
                    <option value="features" {{ old('type') == 'features' ? 'selected' : '' }}>Features</option>
                    <option value="team" {{ old('type') == 'team' ? 'selected' : '' }}>Team</option>
                </select>
                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Display Order</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Active</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Create Section</button>
                <a href="{{ route('admin.pages.sections.index', $page) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection