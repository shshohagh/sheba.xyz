@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- Hero Section --}}
    <section class="hero-section bg-primary text-white">
        <div style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
            <div class="container py-5">
                <div class="row align-items-center" style="min-height: 60vh;">
                    <div class="col-lg-8 mx-auto text-center">
                        <h1 class="display-4 fw-bold mb-3">Find the Perfect Service for Your Home</h1>
                        <p class="lead mb-4 opacity-90">Connect with trusted professionals for all your home service needs — from cleaning and repairs to beauty and wellness.</p>
                        <form class="row g-2 justify-content-center mb-4" action="{{ route('search') }}" method="GET">
                            <div class="col-sm-8 col-md-6">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-search text-primary"></i></span>
                                    <input type="search" class="form-control form-control-lg border-0" name="query" placeholder="What service do you need?">
                                </div>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-light btn-lg px-4 fw-semibold">Search</button>
                            </div>
                        </form>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-lg px-4">Browse Services</a>
                            <a href="#" class="btn btn-light btn-lg px-4">Become a Provider</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section --}}
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Popular Categories</h2>
                <p class="text-muted">Explore our wide range of home service categories</p>
            </div>
            <div class="row g-4">
                @forelse ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                            <div class="card border-0 shadow-sm h-100 category-card">
                                <div class="card-body text-center p-4">
                                    <div class="display-5 mb-3" style="color: #0d6efd;">
                                        <i class="bi bi-{{ $category->icon ?: 'grid-fill' }}"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $category->name }}</h6>
                                    <small class="text-muted">{{ $category->services_count ?? 0 }} services</small>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No categories available right now.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Featured Services Section --}}
    @if ($featuredServices->isNotEmpty())
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Featured Services</h2>
                    <p class="text-muted">Hand-picked services trusted by our community</p>
                </div>
                <div class="row g-4">
                    @foreach ($featuredServices as $service)
                        <div class="col-sm-6 col-lg-3">
                            <div class="card border-0 shadow-sm h-100 service-card">
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" style="height: 160px; background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);">
                                    <i class="bi bi-building fs-1 text-secondary"></i>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="fw-bold mb-1">{{ $service->name }}</h6>
                                    <small class="text-muted mb-2">{{ $service->category->name ?? 'Uncategorized' }}</small>
                                    <p class="fw-bold text-primary fs-5 mb-2">৳{{ number_format($service->price) }}</p>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-person-circle me-1 text-muted"></i>
                                        <small class="text-muted">{{ $service->provider_name }}</small>
                                    </div>
                                    <div class="mb-3">
                                        @php $rating = $service->provider_rating ?? 0; @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $rating ? '-fill' : ($i - 0.5 <= $rating ? '-half' : '') }} text-warning small"></i>
                                        @endfor
                                        <small class="text-muted ms-1">({{ number_format($rating, 1) }})</small>
                                    </div>
                                    <div class="mt-auto">
                                        <a href="{{ route('bookings.create', $service) }}" class="btn btn-primary w-100">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Search Results Section --}}
    @isset($services)
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Search Results</h2>
                    <p class="text-muted">{{ $services->count() }} service(s) found for "{{ request('query') }}"</p>
                </div>
                @if ($services->isNotEmpty())
                    <div class="row g-4">
                        @foreach ($services as $service)
                            <div class="col-sm-6 col-lg-3">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" style="height: 140px; background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);">
                                        <i class="bi bi-building fs-1 text-secondary"></i>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="fw-bold">{{ $service->name }}</h6>
                                        <p class="fw-bold text-primary fs-5">৳{{ number_format($service->price) }}</p>
                                        <a href="{{ route('bookings.create', $service) }}" class="btn btn-outline-primary w-100">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-search fs-1 text-muted"></i>
                        <p class="text-muted mt-2">No services found. Try a different search term.</p>
                    </div>
                @endif
            </div>
        </section>
    @endisset

    {{-- How It Works Section --}}
    <section id="how-it-works" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How It Works</h2>
                <p class="text-muted">Getting started is easy — just three simple steps</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-search fs-1 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Choose a Service</h5>
                    <p class="text-muted">Browse through our categories and find the service you need from our verified professionals.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-calendar-check fs-1 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Book Online</h5>
                    <p class="text-muted">Select your preferred provider, choose a convenient time, and confirm your booking instantly.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-emoji-smile fs-1 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">Get it Done</h5>
                    <p class="text-muted">Sit back and relax as our professional arrives on time to deliver quality service at your doorstep.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Ready to Get Started?</h2>
            <p class="lead mb-4">Join thousands of happy customers who trust Sheba for their home service needs.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('categories.index') }}" class="btn btn-light btn-lg px-4">Browse Services</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">Sign Up Now</a>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    .category-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .service-card {
        transition: transform 0.2s;
    }
    .service-card:hover {
        transform: translateY(-4px);
    }
    .hero-section .input-group-text {
        border-radius: 0.375rem 0 0 0.375rem;
    }
</style>
@endpush
