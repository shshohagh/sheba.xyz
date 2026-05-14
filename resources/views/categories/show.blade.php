@extends('layouts.app')

@section('title', $category->name)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
    </ol>
</nav>

<div class="card border-0 shadow-sm mb-5 animate-fade-up">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            <div class="icon-wrapper bg-primary bg-opacity-10 text-primary" style="width: 80px; height: 80px; font-size: 2.2rem;">
                <i class="bi {{ $category->icon }}"></i>
            </div>
            <div>
                <h1 class="h2 mb-1 gradient-text">{{ $category->name }}</h1>
                <p class="text-muted mb-0">{{ $category->description }}</p>
            </div>
        </div>
    </div>
</div>

@if($services->count() > 0)
    <div class="row g-4">
        @foreach($services as $service)
            <div class="col-md-6 col-lg-4 animate-fade-up delay-{{ min($loop->index + 1, 5) }}">
                <div class="card h-100 border-0 shadow-sm service-card">
                    <div class="image-placeholder bg-light">
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="card-img-top">
                        @else
                            <i class="bi bi-tools display-4 text-secondary"></i>
                        @endif
                        <div class="overlay">৳{{ number_format($service->price) }}</div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="service-name">{{ $service->name }}</h5>
                        <div class="service-provider mb-2">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ $service->provider_name }}</span>
                            <span class="ms-2">
                                @php $rating = round($service->provider_rating); @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $rating ? '-fill' : ($i - 0.5 <= $rating ? '-half' : '') }} text-warning small"></i>
                                @endfor
                                <small class="text-muted">({{ number_format($service->provider_rating, 1) }})</small>
                            </span>
                        </div>
                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($service->description, 100) }}</p>
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('services.show', $service->slug) }}" class="btn btn-sheba-outline btn-sm flex-fill">
                                <i class="bi bi-info-circle"></i> Details
                            </a>
                            <a href="{{ route('bookings.create', $service->id) }}" class="btn btn-sheba btn-sm flex-fill">
                                <i class="bi bi-calendar-plus"></i> Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h5>No Services Available</h5>
        <p>No services available in this category yet.</p>
        <a href="{{ route('categories.index') }}" class="btn btn-sheba-outline">
            <i class="bi bi-arrow-left"></i> Browse Other Categories
        </a>
    </div>
@endif
@endsection
