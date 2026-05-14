@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Dashboard</h1>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card text-bg-primary animate-fade-up delay-1">
                <div class="card-body">
                    <div class="stat-value">{{ $categoriesCount }}</div>
                    <div class="stat-label">Total Categories</div>
                    <i class="bi bi-tags stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-bg-success animate-fade-up delay-2">
                <div class="card-body">
                    <div class="stat-value">{{ $servicesCount }}</div>
                    <div class="stat-label">Total Services</div>
                    <i class="bi bi-box-seam stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-bg-info animate-fade-up delay-3">
                <div class="card-body">
                    <div class="stat-value">{{ $bookingsCount }}</div>
                    <div class="stat-label">Total Bookings</div>
                    <i class="bi bi-calendar-check stat-icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-bg-warning animate-fade-up delay-4">
                <div class="card-body">
                    <div class="stat-value">{{ $pendingBookingsCount }}</div>
                    <div class="stat-label">Pending Bookings</div>
                    <i class="bi bi-clock stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2 text-sheba-primary"></i>Recent Bookings</h5>
                </div>
                <div class="card-body p-0">
                    @php
                        $recentBookings = \App\Models\Booking::with(['user', 'service'])->latest()->take(10)->get();
                    @endphp
                    @if ($recentBookings->count())
                        <div class="table-responsive">
                            <table class="table table-sheba mb-0">
                                <thead>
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
                                                <span class="badge-status {{ $booking->status }}">
                                                    {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5>No bookings yet</h5>
                            <p>Bookings will appear here once customers start placing orders.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0"><i class="bi bi-link-45deg me-2 text-sheba-primary"></i>Quick Links</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action d-flex align-items-center py-3">
                        <i class="bi bi-tags me-3 fs-5 text-primary"></i> Manage Categories
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="list-group-item list-group-item-action d-flex align-items-center py-3">
                        <i class="bi bi-box-seam me-3 fs-5 text-success"></i> Manage Services
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="list-group-item list-group-item-action d-flex align-items-center py-3">
                        <i class="bi bi-calendar-check me-3 fs-5 text-info"></i> Manage Bookings
                    </a>
                    <a href="{{ route('admin.services.create') }}" class="list-group-item list-group-item-action d-flex align-items-center py-3">
                        <i class="bi bi-plus-circle me-3 fs-5 text-sheba-primary"></i> Add New Service
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="list-group-item list-group-item-action d-flex align-items-center py-3">
                        <i class="bi bi-plus-circle me-3 fs-5 text-sheba-primary"></i> Add New Category
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
