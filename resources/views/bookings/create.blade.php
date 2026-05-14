@extends('layouts.app')

@section('title', 'Book ' . $service->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Bookings</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $service->name }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-1">{{ $service->name }}</h5>
                        <small class="text-muted"><i class="bi bi-person-circle"></i> {{ $service->provider_name }}</small>
                    </div>
                    <span class="badge bg-primary fs-6">৳{{ number_format($service->price) }}</span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title mb-4"><i class="bi bi-pencil-square"></i> Booking Details</h5>

                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="scheduled_date" class="form-label">Scheduled Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('scheduled_date') is-invalid @enderror"
                                   id="scheduled_date" name="scheduled_date"
                                   value="{{ old('scheduled_date') }}" min="{{ date('Y-m-d') }}" required>
                            @error('scheduled_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="scheduled_time" class="form-label">Scheduled Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('scheduled_time') is-invalid @enderror"
                                   id="scheduled_time" name="scheduled_time" value="{{ old('scheduled_time') }}" required>
                            @error('scheduled_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                   id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. 017XXXXXXXX" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Service Address <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      id="address" name="address" rows="3" placeholder="Enter your full address"
                                      required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes" name="notes" rows="3"
                                      placeholder="Any special instructions...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <div>
                            <small class="text-muted">Total Price:</small>
                            <span class="fw-bold h5 text-primary ms-2">৳{{ number_format($service->price) }}</span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Confirm Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title mb-3"><i class="bi bi-receipt"></i> Order Summary</h5>

                <div class="bg-light rounded p-3 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="rounded w-100 h-100 object-fit-cover">
                            @else
                                <i class="bi bi-tools fs-2 text-secondary"></i>
                            @endif
                        </div>
                        <div>
                            <h6 class="mb-1">{{ $service->name }}</h6>
                            <small class="text-muted"><i class="bi bi-person-circle"></i> {{ $service->provider_name }}</small>
                        </div>
                    </div>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Service Price</span>
                        <span>৳{{ number_format($service->price) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">VAT / Tax</span>
                        <span>৳0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0 fw-bold">
                        <span>Total</span>
                        <span class="text-primary">৳{{ number_format($service->price) }}</span>
                    </li>
                </ul>

                <div class="mt-3 small text-muted">
                    <p class="mb-1"><i class="bi bi-shield-check text-success"></i> Secure booking with Sheba.xyz guarantee</p>
                    <p class="mb-0"><i class="bi bi-arrow-repeat text-info"></i> Free cancellation within 24 hours</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
