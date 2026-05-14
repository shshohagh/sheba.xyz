@extends('layouts.app')

@section('title', $category->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
    </ol>
</nav>

<div class="mb-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <i class="bi {{ $category->icon }} display-4 text-primary"></i>
        <div>
            <h1 class="h2 mb-1">{{ $category->name }}</h1>
            <p class="text-muted mb-0">{{ $category->description }}</p>
        </div>
    </div>
</div>

@if($services->count() > 0)
    <div class="row g-4">
        @foreach($services as $service)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm service-card">
                    <div class="service-img-placeholder bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="card-img-top h-100 w-100 object-fit-cover">
                        @else
                            <i class="bi bi-tools display-3 text-secondary"></i>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $service->name }}</h5>
                        <p class="card-text text-primary fw-bold h5">৳{{ number_format($service->price) }}</p>
                        <div class="mb-2">
                            <i class="bi bi-person-circle text-muted"></i>
                            <span class="small text-muted">{{ $service->provider_name }}</span>
                            <div class="d-inline-block ms-2">
                                @php $rating = round($service->provider_rating); @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $rating ? '-fill' : ($i - 0.5 <= $rating ? '-half' : '') }} text-warning small"></i>
                                @endfor
                                <small class="text-muted">({{ number_format($service->provider_rating, 1) }})</small>
                            </div>
                        </div>
                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($service->description, 100) }}</p>
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="bi bi-info-circle"></i> View Details
                            </a>
                            <a href="{{ route('bookings.create', $service->id) }}" class="btn btn-primary btn-sm flex-fill">
                                <i class="bi bi-calendar-plus"></i> Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-inbox display-1 text-muted"></i>
        <p class="lead text-muted mt-3">No services available in this category yet.</p>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Browse Other Categories
        </a>
    </div>
@endif
@endsection

@push('styles')
<style>
    .service-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endpush
