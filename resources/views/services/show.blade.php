@extends('layouts.app')

@section('title', $service->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('categories.show', $service->category->slug) }}">{{ $service->category->name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $service->name }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="service-main-img bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="card-img-top h-100 w-100 object-fit-cover rounded">
                @else
                    <i class="bi bi-tools display-1 text-secondary"></i>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 class="card-title h3 mb-0">{{ $service->name }}</h2>
                    <span class="badge bg-primary fs-5">৳{{ number_format($service->price) }}</span>
                </div>

                <div class="mb-4">
                    <h5 class="fw-semibold">Description</h5>
                    <p class="text-muted">{{ $service->description }}</p>
                </div>

                @if($service->what_included && count($service->what_included) > 0)
                    <div>
                        <h5 class="fw-semibold"><i class="bi bi-check-circle text-success"></i> What's Included</h5>
                        <ul class="list-group list-group-flush">
                            @foreach($service->what_included as $item)
                                <li class="list-group-item px-0">
                                    <i class="bi bi-check-lg text-success me-2"></i> {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="card-title"><i class="bi bi-person-badge"></i> Service Provider</h5>
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-person-circle display-6 text-secondary me-3"></i>
                    <div>
                        <h6 class="mb-1">{{ $service->provider_name }}</h6>
                        <div>
                            @php $rating = round($service->provider_rating); @endphp
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $rating ? '-fill' : ($i - 0.5 <= $rating ? '-half' : '') }} text-warning"></i>
                            @endfor
                            <small class="text-muted">({{ number_format($service->provider_rating, 1) }})</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Price:</span>
                    <span class="fw-bold h5 mb-0 text-primary">৳{{ number_format($service->price) }}</span>
                </div>
                <a href="{{ route('bookings.create', $service->id) }}" class="btn btn-primary w-100 mb-3">
                    <i class="bi bi-calendar-plus"></i> Book Now
                </a>
                <hr>
                <h6><i class="bi bi-info-circle"></i> Contact Info</h6>
                <p class="small text-muted mb-1"><i class="bi bi-telephone"></i> {{ $service->provider_phone ?? 'Contact via booking' }}</p>
                <p class="small text-muted mb-0"><i class="bi bi-envelope"></i> {{ $service->provider_email ?? 'Contact via booking' }}</p>
            </div>
        </div>
    </div>
</div>

@if($relatedServices->count() > 0)
    <div class="mt-5">
        <h3 class="h4 mb-4"><i class="bi bi-arrow-repeat"></i> Related Services</h3>
        <div class="row g-4">
            @foreach($relatedServices as $related)
                <div class="col-6 col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 140px;">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="card-img-top h-100 w-100 object-fit-cover">
                            @else
                                <i class="bi bi-tools display-5 text-secondary"></i>
                            @endif
                        </div>
                        <div class="card-body text-center">
                            <h6 class="card-title small">{{ $related->name }}</h6>
                            <p class="text-primary fw-bold mb-2">৳{{ number_format($related->price) }}</p>
                            <a href="{{ route('services.show', $related->slug) }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
