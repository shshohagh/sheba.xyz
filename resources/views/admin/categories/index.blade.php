@extends('layouts.admin')
@section('title', 'Manage Categories')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Manage Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-sheba">
            <i class="bi bi-plus-lg me-1"></i> Add New Category
        </a>
    </div>

    <div class="card border-0 shadow-sm animate-fade-up">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sheba mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Icon</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td><i class="bi {{ $category->icon }} fs-5 text-sheba-primary"></i></td>
                                <td>
                                    @if ($category->status)
                                        <span class="badge-status completed"><i class="bi bi-check-circle"></i> Active</span>
                                    @else
                                        <span class="badge-status cancelled"><i class="bi bi-x-circle"></i> Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sheba-outline btn-sm me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sheba-outline btn-sm" type="submit" style="border-color: #ef5350; color: #ef5350;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>No categories yet</h5>
                                        <p>Get started by creating your first category.</p>
                                        <a href="{{ route('admin.categories.create') }}" class="btn btn-sheba">
                                            <i class="bi bi-plus-lg me-1"></i> Add New Category
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
