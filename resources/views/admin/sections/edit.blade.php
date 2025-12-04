@extends('layouts.admin')

@section('title', 'Edit Section')
@section('page-title', 'Edit Section: ' . $section->name)

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sections.update', $section) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Section Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $section->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Section Type *</label>
                <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                    <option value="hero" {{ old('type', $section->type) == 'hero' ? 'selected' : '' }}>Hero</option>
                    <option value="card_grid" {{ old('type', $section->type) == 'card_grid' ? 'selected' : '' }}>Card Grid</option>
                    <option value="text_block" {{ old('type', $section->type) == 'text_block' ? 'selected' : '' }}>Text Block</option>
                    <option value="features" {{ old('type', $section->type) == 'features' ? 'selected' : '' }}>Features</option>
                    <option value="team" {{ old('type', $section->type) == 'team' ? 'selected' : '' }}>Team</option>
                </select>
                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Display Order</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', $section->order) }}">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ old('is_active', $section->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Active</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Section</button>
                <a href="{{ route('admin.pages.sections.index', $section->page) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection