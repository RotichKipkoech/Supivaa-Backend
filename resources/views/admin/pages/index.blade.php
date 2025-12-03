@extends('layouts.admin')

@section('title', 'Pages')
@section('page-title', 'Manage Pages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Pages</h2>
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">+ New Page</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                <tr>
                    <td>{{ $page->title }}</td>
                    <td>/{{ $page->slug }}</td>
                    <td>
                        <span class="badge bg-{{ $page->is_published ? 'success' : 'secondary' }}">
                            {{ $page->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td>{{ $page->order }}</td>
                    <td>
                        <a href="{{ route('admin.pages.sections.index', $page) }}" class="btn btn-sm btn-info">Sections</a>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No pages found. Create your first page!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $pages->links() }}
    </div>
</div>
@endsection