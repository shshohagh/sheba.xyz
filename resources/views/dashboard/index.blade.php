@extends('layouts.app')

@section('title', 'My Dashboard')

@php
    $pendingCount = auth()->user()->bookings()->where('status', 'pending')->count();
    $completedCount = auth()->user()->bookings()->where('status', 'completed')->count();
@endphp

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</nav>

<h1 class="h2 mb-4"><i class="bi bi-speedometer2"></i> My Dashboard</h1>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body text-center p-4">
                <i class="bi bi-calendar-check display-4"></i>
                <h3 class="mt-2 mb-0">{{ $bookingsCount }}</h3>
                <p class="mb-0 opacity-75">Total Bookings</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body text-center p-4">
                <i class="bi bi-clock display-4"></i>
                <h3 class="mt-2 mb-0">{{ $pendingCount }}</h3>
                <p class="mb-0 opacity-75">Pending Bookings</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body text-center p-4">
                <i class="bi bi-check-all display-4"></i>
                <h3 class="mt-2 mb-0">{{ $completedCount }}</h3>
                <p class="mb-0 opacity-75">Completed Bookings</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Bookings</h5>
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary btn-sm">View All</a>
            </div>
            @if($recentBookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Service</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBookings as $booking)
                                <tr>
                                    <td>
                                        <a href="{{ route('services.show', $booking->service->slug) }}" class="text-decoration-none">
                                            {{ $booking->service->name }}
                                        </a>
                                    </td>
                                    <td>{{ $booking->scheduled_date->format('M d, Y') }}</td>
                                    <td>
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-warning text-dark',
                                                'confirmed' => 'bg-info text-white',
                                                'in_progress' => 'bg-primary text-white',
                                                'completed' => 'bg-success text-white',
                                                'cancelled' => 'bg-danger text-white',
                                            ];
                                            $class = $statusClasses[$booking->status] ?? 'bg-secondary text-white';
                                        @endphp
                                        <span class="badge {{ $class }}">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                                    </td>
                                    <td class="fw-bold text-primary">৳{{ number_format($booking->total_price) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="card-body text-center py-4">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <p class="text-muted mt-2">No bookings yet.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('categories.index') }}" class="btn btn-primary">
                        <i class="bi bi-grid"></i> Browse Services
                    </a>
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-calendar-check"></i> My Bookings
                    </a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0"><i class="bi bi-person-circle"></i> Profile</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ auth()->user()->name }}</strong></p>
                <p class="text-muted small mb-0"><i class="bi bi-envelope"></i> {{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
