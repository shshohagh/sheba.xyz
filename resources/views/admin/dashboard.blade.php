@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Admin Dashboard</h1>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Categories</h6>
                            <h2 class="mb-0">{{ $categoriesCount }}</h2>
                        </div>
                        <i class="bi bi-tags fs-1 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Services</h6>
                            <h2 class="mb-0">{{ $servicesCount }}</h2>
                        </div>
                        <i class="bi bi-box-seam fs-1 text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Bookings</h6>
                            <h2 class="mb-0">{{ $bookingsCount }}</h2>
                        </div>
                        <i class="bi bi-calendar-check fs-1 text-info opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pending Bookings</h6>
                            <h2 class="mb-0">{{ $pendingBookingsCount }}</h2>
                        </div>
                        <i class="bi bi-clock fs-1 text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>Recent Bookings</h5>
                </div>
                <div class="card-body p-0">
                    @php
                        $recentBookings = \App\Models\Booking::with(['user', 'service'])->latest()->take(10)->get();
                    @endphp
                    @if ($recentBookings->count())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentBookings as $booking)
                                        <tr>
                                            <td>{{ $booking->id }}</td>
                                            <td>{{ $booking->user->name }}</td>
                                            <td>{{ $booking->service->name }}</td>
                                            <td>{{ $booking->scheduled_date ? $booking->scheduled_date->format('M d, Y') : 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $booking->status === 'completed' ? 'success' : ($booking->status === 'cancelled' ? 'danger' : ($booking->status === 'pending' ? 'warning' : 'info')) }}">
                                                    {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            <span>No bookings yet.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-link-45deg me-2"></i>Quick Links</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="bi bi-tags me-3 fs-5"></i> Manage Categories
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="bi bi-box-seam me-3 fs-5"></i> Manage Services
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="bi bi-calendar-check me-3 fs-5"></i> Manage Bookings
                    </a>
                    <a href="{{ route('admin.services.create') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="bi bi-plus-circle me-3 fs-5"></i> Add New Service
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="bi bi-plus-circle me-3 fs-5"></i> Add New Category
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
