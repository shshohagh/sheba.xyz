@extends('layouts.app')

@section('title', 'My Dashboard')

@php
    $pendingCount = auth()->user()->bookings()->where('status', 'pending')->count();
    $completedCount = auth()->user()->bookings()->where('status', 'completed')->count();
@endphp

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4 animate-fade-up">
    <div>
        <h2 class="gradient-text fw-bold mb-1">My Dashboard</h2>
        <p class="text-muted small mb-0">Welcome back, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4 animate-fade-up delay-1">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);">
            <div class="card-body p-4">
                <i class="stat-icon bi bi-calendar-check"></i>
                <div class="stat-value">{{ $bookingsCount }}</div>
                <div class="stat-label">Total Bookings</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 animate-fade-up delay-2">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);">
            <div class="card-body p-4">
                <i class="stat-icon bi bi-clock"></i>
                <div class="stat-value">{{ $pendingCount }}</div>
                <div class="stat-label">Pending Bookings</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 animate-fade-up delay-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);">
            <div class="card-body p-4">
                <i class="stat-icon bi bi-check-all"></i>
                <div class="stat-value">{{ $completedCount }}</div>
                <div class="stat-label">Completed Bookings</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm animate-fade-up delay-3">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Recent Bookings</h5>
                <a href="{{ route('bookings.index') }}" class="btn btn-sheba-outline btn-sm">View All</a>
            </div>
            @if($recentBookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sheba align-middle mb-0">
                        <thead>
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
                                        <a href="{{ route('services.show', $booking->service->slug) }}" class="text-decoration-none fw-semibold">
                                            {{ $booking->service->name }}
                                        </a>
                                    </td>
                                    <td>{{ $booking->scheduled_date->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge-status {{ $booking->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                        </span>
                                    </td>
                                    <td class="fw-bold" style="color: var(--sheba-primary);">৳{{ number_format($booking->total_price) }}</td>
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
        <div class="card border-0 shadow-sm animate-fade-up delay-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-lightning text-warning me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('categories.index') }}" class="btn btn-sheba">
                        <i class="bi bi-grid"></i> Browse Services
                    </a>
                    <a href="{{ route('bookings.index') }}" class="btn btn-sheba-outline">
                        <i class="bi bi-calendar-check"></i> My Bookings
                    </a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4 animate-fade-up delay-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-person-circle text-primary me-2"></i>Profile</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: var(--sheba-gradient); color: #fff; font-size: 1.1rem; font-weight: 700;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="fw-bold mb-0">{{ auth()->user()->name }}</p>
                        <p class="text-muted small mb-0"><i class="bi bi-envelope"></i> {{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
