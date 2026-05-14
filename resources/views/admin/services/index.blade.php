@extends('layouts.admin')
@section('title', 'Manage Services')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Manage Services</h1>
        <a href="{{ route('admin.services.create') }}" class="btn btn-sheba">
            <i class="bi bi-plus-lg me-1"></i> Add New Service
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
                            <th>Category</th>
                            <th>Price</th>
                            <th>Provider</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td>{{ $service->id }}</td>
                                <td class="fw-semibold">{{ $service->name }}</td>
                                <td>{{ $service->category->name ?? 'N/A' }}</td>
                                <td class="fw-bold text-sheba-primary">৳{{ number_format($service->price) }}</td>
                                <td>{{ $service->provider_name ?? 'N/A' }}</td>
                                <td>
                                    @if ($service->status)
                                        <span class="badge-status completed"><i class="bi bi-check-circle"></i> Active</span>
                                    @else
                                        <span class="badge-status cancelled"><i class="bi bi-x-circle"></i> Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sheba-outline btn-sm me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this service?')">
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
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>No services yet</h5>
                                        <p>Get started by adding your first service.</p>
                                        <a href="{{ route('admin.services.create') }}" class="btn btn-sheba">
                                            <i class="bi bi-plus-lg me-1"></i> Add New Service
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

    <div class="mt-4 d-flex justify-content-center">
        {{ $services->links() }}
    </div>
@endsection
