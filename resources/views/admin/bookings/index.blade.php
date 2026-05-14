@extends('layouts.admin')
@section('title', 'Manage Bookings')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Manage Bookings</h1>
    </div>

    <div class="card border-0 shadow-sm animate-fade-up">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sheba mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td class="fw-semibold">{{ $booking->user->name ?? 'N/A' }}</td>
                                <td>{{ $booking->service->name ?? 'N/A' }}</td>
                                <td>{{ $booking->scheduled_date ? $booking->scheduled_date->format('M d, Y') : 'N/A' }}</td>
                                <td class="fw-bold">৳{{ number_format($booking->total_price ?? 0, 2) }}</td>
                                <td>
                                    <span class="badge-status {{ $booking->status }}">
                                        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                        {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group input-group-sm" style="max-width: 220px; margin-left: auto;">
                                            <select name="status" class="form-select form-select-sm">
                                                <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                <option value="in_progress" {{ $booking->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                            <button class="btn btn-sheba btn-sm" type="submit">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>No bookings yet</h5>
                                        <p>Bookings will appear here once customers start placing orders.</p>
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
