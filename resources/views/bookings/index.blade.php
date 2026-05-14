@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">My Bookings</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0"><i class="bi bi-calendar-check"></i> My Bookings</h1>
    <a href="{{ route('categories.index') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Book New Service
    </a>
</div>

@if($bookings->count() > 0)
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>
                                <a href="{{ route('services.show', $booking->service->slug) }}" class="text-decoration-none fw-medium">
                                    {{ $booking->service->name }}
                                </a>
                                <br>
                                <small class="text-muted"><i class="bi bi-person-circle"></i> {{ $booking->service->provider_name }}</small>
                            </td>
                            <td>{{ $booking->scheduled_date->format('M d, Y') }}</td>
                            <td>{{ date('h:i A', strtotime($booking->scheduled_time)) }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-warning text-dark',
                                        'confirmed' => 'bg-info text-white',
                                        'in_progress' => 'bg-primary text-white',
                                        'completed' => 'bg-success text-white',
                                        'cancelled' => 'bg-danger text-white',
                                    ];
                                    $statusIcons = [
                                        'pending' => 'bi-clock',
                                        'confirmed' => 'bi-check-circle',
                                        'in_progress' => 'bi-arrow-repeat',
                                        'completed' => 'bi-check-all',
                                        'cancelled' => 'bi-x-circle',
                                    ];
                                    $class = $statusClasses[$booking->status] ?? 'bg-secondary text-white';
                                    $icon = $statusIcons[$booking->status] ?? 'bi-question-circle';
                                @endphp
                                <span class="badge {{ $class }}">
                                    <i class="bi {{ $icon }}"></i> {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>
                            <td class="fw-bold text-primary">৳{{ number_format($booking->total_price) }}</td>
                            <td>
                                @if($booking->status === 'pending')
                                    <form method="POST" action="{{ route('bookings.cancel', $booking->id) }}" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-calendar-x display-1 text-muted"></i>
        <p class="lead text-muted mt-3">You haven't made any bookings yet.</p>
        <a href="{{ route('categories.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Book a Service Now
        </a>
    </div>
@endif
@endsection
