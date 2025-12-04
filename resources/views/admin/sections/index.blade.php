@extends('layouts.admin')

@section('title', 'Page Sections')
@section('page-title', 'Sections for: ' . $page->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Sections</h2>
    <div>
        <a href="{{ route('admin.pages.sections.create', $page) }}" class="btn btn-primary">+ Add Section</a>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Back to Pages</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sections as $section)
                <tr>
                    <td>{{ $section->name }}</td>
                    <td><span class="badge bg-info">{{ $section->type }}</span></td>
                    <td>{{ $section->order }}</td>
                    <td>
                        <span class="badge bg-{{ $section->is_active ? 'success' : 'secondary' }}">
                            {{ $section->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.sections.edit', $section) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.sections.destroy', $section) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this section?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No sections yet. Create your first section!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection