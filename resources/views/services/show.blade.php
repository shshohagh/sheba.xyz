@extends('layouts.app')

@section('title', $service->name)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categories.show', $service->category->slug) }}">{{ $service->category->name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $service->name }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4 overflow-hidden animate-fade-up">
            <div class="service-main-img bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-100 h-100" style="object-fit: cover;">
                @else
                    <i class="bi bi-tools display-1 text-secondary"></i>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 animate-fade-up delay-1">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <h2 class="h3 mb-0">{{ $service->name }}</h2>
                    <span class="badge rounded-pill px-3 py-2 fs-6" style="background: var(--sheba-gradient); color: #fff;">৳{{ number_format($service->price) }}</span>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-file-text me-2 text-primary"></i>Description</h5>
                    <p class="text-muted" style="line-height: 1.8;">{{ $service->description }}</p>
                </div>

                @if($service->what_included && count($service->what_included) > 0)
                    <div>
                        <h5 class="fw-bold mb-3"><i class="bi bi-check-circle text-success me-2"></i>What's Included</h5>
                        <div class="row g-2">
                            @foreach($service->what_included as $item)
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-2 p-2 rounded" style="background: var(--sheba-primary-light);">
                                        <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
                                        <span>{{ $item }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm animate-fade-up delay-2" style="position: sticky; top: 90px;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: var(--sheba-gradient); color: #fff; font-size: 1.4rem; font-weight: 700;">
                        {{ strtoupper(substr($service->provider_name, 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">{{ $service->provider_name }}</h6>
                        <div>
                            @php $rating = round($service->provider_rating); @endphp
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $rating ? '-fill' : ($i - 0.5 <= $rating ? '-half' : '') }} text-warning small"></i>
                            @endfor
                            <small class="text-muted">({{ number_format($service->provider_rating, 1) }})</small>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-muted">Total Price</span>
                    <span class="h4 mb-0 gradient-text fw-bold">৳{{ number_format($service->price) }}</span>
                </div>

                <a href="{{ route('bookings.create', $service->id) }}" class="btn btn-sheba w-100 btn-lg mb-3">
                    <i class="bi bi-calendar-plus"></i> Book Now
                </a>

                <hr>

                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Contact Info</h6>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-telephone text-primary"></i>
                    <span class="small text-muted">{{ $service->provider_phone ?? 'Contact via booking' }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-envelope text-primary"></i>
                    <span class="small text-muted">{{ $service->provider_email ?? 'Contact via booking' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@if($relatedServices->count() > 0)
    <div class="mt-5 animate-fade-up delay-3">
        <div class="section-header text-start mb-4">
            <span class="section-badge"><i class="bi bi-arrow-repeat"></i> Related</span>
            <h2 class="h4 mb-0 gradient-text">Related Services</h2>
        </div>
        <div class="row g-4">
            @foreach($relatedServices as $related)
                <div class="col-6 col-md-3">
                    <div class="card h-100 border-0 shadow-sm service-card">
                        <div class="image-placeholder bg-light" style="height: 140px;">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="card-img-top">
                            @else
                                <i class="bi bi-tools display-5 text-secondary"></i>
                            @endif
                            <div class="overlay">৳{{ number_format($related->price) }}</div>
                        </div>
                        <div class="card-body text-center">
                            <h6 class="service-name small">{{ $related->name }}</h6>
                            <a href="{{ route('services.show', $related->slug) }}" class="btn btn-sheba-outline btn-sm w-100 mt-2">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
