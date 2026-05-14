@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">My Bookings</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4 animate-fade-up">
    <div>
        <h2 class="gradient-text fw-bold mb-1">My Bookings</h2>
        <p class="text-muted small mb-0">Manage your service bookings</p>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-sheba">
        <i class="bi bi-plus-circle"></i> Book New Service
    </a>
</div>

@if($bookings->count() > 0)
    <div class="card border-0 shadow-sm animate-fade-up delay-1">
        <div class="table-responsive">
            <table class="table table-sheba align-middle mb-0">
                <thead>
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
                        @php
                            $statusIcons = [
                                'pending' => 'bi-clock',
                                'confirmed' => 'bi-check-circle',
                                'in_progress' => 'bi-arrow-repeat',
                                'completed' => 'bi-check-all',
                                'cancelled' => 'bi-x-circle',
                            ];
                            $icon = $statusIcons[$booking->status] ?? 'bi-question-circle';
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('services.show', $booking->service->slug) }}" class="text-decoration-none fw-semibold">
                                    {{ $booking->service->name }}
                                </a>
                                <br>
                                <small class="text-muted"><i class="bi bi-person-circle"></i> {{ $booking->service->provider_name }}</small>
                            </td>
                            <td>{{ $booking->scheduled_date->format('M d, Y') }}</td>
                            <td>{{ date('h:i A', strtotime($booking->scheduled_time)) }}</td>
                            <td>
                                <span class="badge-status {{ $booking->status }}">
                                    <i class="bi {{ $icon }}"></i> {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>
                            <td class="fw-bold" style="color: var(--sheba-primary);">৳{{ number_format($booking->total_price) }}</td>
                            <td>
                                @if($booking->status === 'pending')
                                    <form method="POST" action="{{ route('bookings.cancel', $booking->id) }}" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sheba-outline btn-sm">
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
    <div class="empty-state animate-scale">
        <i class="bi bi-calendar-x"></i>
        <h5>No Bookings Yet</h5>
        <p>You haven't made any bookings yet. Browse our services and book your first one!</p>
        <a href="{{ route('categories.index') }}" class="btn btn-sheba">
            <i class="bi bi-plus-circle"></i> Book a Service Now
        </a>
    </div>
@endif
@endsection
