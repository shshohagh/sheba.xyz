@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- Hero Section --}}
    <section class="hero-section">
        <div class="hero-bg"></div>
        <div class="hero-particles">
            <div class="hero-particle"></div>
            <div class="hero-particle"></div>
            <div class="hero-particle"></div>
            <div class="hero-particle"></div>
            <div class="hero-particle"></div>
            <div class="hero-particle"></div>
        </div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <div class="hero-badge animate-fade-up">
                        <i class="bi bi-shield-check"></i> Trusted by 10,000+ customers
                    </div>
                    <h1 class="hero-title text-white animate-fade-up delay-1">
                        Find the <span class="gradient-text">Perfect Service</span> for Your Home
                    </h1>
                    <p class="hero-subtitle animate-fade-up delay-2">
                        Connect with trusted professionals for all your home service needs — from cleaning and repairs to beauty and wellness.
                    </p>
                    <form class="hero-search animate-fade-up delay-3" action="{{ route('search') }}" method="GET">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="search" class="form-control" name="query" placeholder="What service do you need?">
                        </div>
                        <button type="submit" class="btn-search">Search</button>
                    </form>
                    <div class="hero-stats animate-fade-up delay-4">
                        <div>
                            <div class="hero-stat-value gradient-text">12</div>
                            <div class="hero-stat-label">Categories</div>
                        </div>
                        <div>
                            <div class="hero-stat-value gradient-text">48+</div>
                            <div class="hero-stat-label">Services</div>
                        </div>
                        <div>
                            <div class="hero-stat-value gradient-text">10k+</div>
                            <div class="hero-stat-label">Customers</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-image-wrapper animate-fade-right delay-3">
                        <div class="main-image d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, rgba(0,184,148,0.15) 0%, rgba(108,92,231,0.15) 100%); height: 400px; border-radius: var(--sheba-radius-lg);">
                            <i class="bi bi-building" style="font-size: 6rem; color: rgba(255,255,255,0.15);"></i>
                        </div>
                        <div class="floating-card floating-card-1">
                            <div class="icon" style="background: var(--sheba-primary-light); color: var(--sheba-primary);">
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <div class="text">
                                <small>Top Rated</small>
                                <strong class="d-block">4.8 ★ Avg</strong>
                            </div>
                        </div>
                        <div class="floating-card floating-card-2">
                            <div class="icon" style="background: #eef2ff; color: #6c5ce7;">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="text">
                                <small>Verified</small>
                                <strong class="d-block">500+ Pros</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section --}}
    <section class="py-5">
        <div class="container">
            <div class="section-header animate-fade-up">
                <span class="section-badge"><i class="bi bi-grid"></i> Categories</span>
                <h2>Popular Categories</h2>
                <p>Explore our wide range of home service categories</p>
                <div class="sheba-divider"></div>
            </div>
            <div class="row g-4">
                @forelse ($categories as $index => $category)
                    @php
                        $iconColors = ['#00b894', '#6c5ce7', '#fd79a8', '#fdcb6e', '#00cec9', '#e17055'];
                        $bgIndex = $index % count($iconColors);
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3 animate-fade-up" style="animation-delay: {{ 0.1 * $index }}s;">
                        <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                            <div class="card category-card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <div class="icon-wrapper" style="background: {{ $iconColors[$bgIndex] }}15; color: {{ $iconColors[$bgIndex] }};">
                                        <i class="bi bi-{{ $category->icon ?: 'grid-fill' }}"></i>
                                    </div>
                                    <div class="category-name">{{ $category->name }}</div>
                                    <div class="service-count">{{ $category->services_count ?? 0 }} services</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5>No Categories</h5>
                            <p>No categories available right now.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Featured Services Section --}}
    @if ($featuredServices->isNotEmpty())
        <section class="py-5" style="background: #f8f9fa;">
            <div class="container">
                <div class="section-header animate-fade-up">
                    <span class="section-badge"><i class="bi bi-star-fill"></i> Featured</span>
                    <h2>Featured Services</h2>
                    <p>Hand-picked services trusted by our community</p>
                    <div class="sheba-divider"></div>
                </div>
                <div class="row g-4">
                    @foreach ($featuredServices as $index => $service)
                        <div class="col-sm-6 col-lg-3 animate-fade-up" style="animation-delay: {{ 0.1 * $index }}s;">
                            <div class="card service-card h-100 border-0 shadow-sm">
                                <div class="image-placeholder" style="background: linear-gradient(135deg, #e6faf6 0%, #eef2ff 100%);">
                                    <i class="bi bi-building" style="font-size: 2.5rem; color: #ccc;"></i>
                                    <span class="overlay"><i class="bi bi-star-fill me-1"></i>Featured</span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="service-category">{{ $service->category->name ?? 'Uncategorized' }}</div>
                                    <div class="service-name">{{ $service->name }}</div>
                                    <div class="service-price mb-2">৳{{ number_format($service->price) }}</div>
                                    <div class="service-provider mb-2">
                                        <i class="bi bi-person-circle me-1"></i> {{ $service->provider_name }}
                                    </div>
                                    <div class="mb-3">
                                        @php $rating = $service->provider_rating ?? 0; @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $rating ? '-fill' : ($i - 0.5 <= $rating ? '-half' : '') }}" style="color: #fdcb6e; font-size: 0.85rem;"></i>
                                        @endfor
                                        <small class="text-muted ms-1">({{ number_format($rating, 1) }})</small>
                                    </div>
                                    <div class="mt-auto">
                                        <a href="{{ route('bookings.create', $service) }}" class="btn btn-book w-100"><i class="bi bi-calendar-check me-1"></i> Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- How It Works Section --}}
    <section id="how-it-works" class="py-5">
        <div class="container">
            <div class="section-header animate-fade-up">
                <span class="section-badge"><i class="bi bi-gear"></i> How It Works</span>
                <h2>Getting Started is Easy</h2>
                <p>Three simple steps to get your service done</p>
                <div class="sheba-divider"></div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 animate-fade-up delay-1">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h5>Choose a Service</h5>
                        <p>Browse through our categories and find the service you need from our verified professionals.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-fade-up delay-3">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h5>Book Online</h5>
                        <p>Select your preferred provider, choose a convenient time, and confirm your booking instantly.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-fade-up delay-5">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h5>Get it Done</h5>
                        <p>Sit back and relax as our professional arrives on time to deliver quality service at your doorstep.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Search Results Section --}}
    @isset($services)
        <section class="py-5" style="background: #f8f9fa;">
            <div class="container">
                <div class="section-header animate-fade-up">
                    <span class="section-badge"><i class="bi bi-search"></i> Results</span>
                    <h2>Search Results</h2>
                    <p>{{ $services->count() }} service(s) found for "{{ request('query') }}"</p>
                </div>
                @if ($services->isNotEmpty())
                    <div class="row g-4">
                        @foreach ($services as $index => $service)
                            <div class="col-sm-6 col-lg-3 animate-fade-up" style="animation-delay: {{ 0.1 * $index }}s;">
                                <div class="card service-card h-100 border-0 shadow-sm">
                                    <div class="image-placeholder" style="background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);">
                                        <i class="bi bi-building" style="font-size: 2.5rem; color: #ccc;"></i>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <div class="service-name">{{ $service->name }}</div>
                                        <div class="service-price mb-3">৳{{ number_format($service->price) }}</div>
                                        <div class="mt-auto">
                                            <a href="{{ route('bookings.create', $service) }}" class="btn btn-book w-100"><i class="bi bi-calendar-check me-1"></i> Book Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-search"></i>
                        <h5>No Results</h5>
                        <p>No services found. Try a different search term.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-sheba">Browse Categories</a>
                    </div>
                @endif
            </div>
        </section>
    @endisset

    {{-- CTA Section --}}
    <section class="py-5" style="background: var(--sheba-gradient-reverse);">
        <div class="container text-center">
            <div class="animate-fade-up">
                <h2 class="fw-bold text-white mb-3" style="font-size: 2.2rem;">Ready to Get Started?</h2>
                <p class="lead mb-4" style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto 1.5rem;">Join thousands of happy customers who trust Sheba for their home service needs.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('categories.index') }}" class="btn btn-light btn-sheba-outline px-4 py-2 fw-semibold" style="border-color: #fff; color: #fff;">Browse Services</a>
                    <a href="{{ route('register') }}" class="btn btn-light px-4 py-2 fw-semibold" style="border-radius: 50px; color: var(--sheba-dark);">Sign Up Now</a>
                </div>
            </div>
        </div>
    </section>
@endsection
