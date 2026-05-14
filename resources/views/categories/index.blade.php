@extends('layouts.app')

@section('title', 'All Categories')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-custom">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Categories</li>
    </ol>
</nav>

<div class="section-header text-start mb-5">
    <span class="section-badge"><i class="bi bi-grid"></i> Browse</span>
    <h2 class="gradient-text">All Categories</h2>
    <p>Explore our wide range of professional services</p>
</div>

@if($categories->count() > 0)
    <div class="row g-4">
        @foreach($categories as $category)
            @php
                $colors = [
                    'bg-primary bg-opacity-10 text-primary',
                    'bg-success bg-opacity-10 text-success',
                    'bg-warning bg-opacity-10 text-warning',
                    'bg-info bg-opacity-10 text-info',
                    'bg-danger bg-opacity-10 text-danger',
                    'bg-secondary bg-opacity-10 text-secondary',
                ];
                $colorClass = $colors[$loop->index % count($colors)];
            @endphp
            <div class="col-md-6 col-lg-4 animate-fade-up delay-{{ min($loop->index + 1, 5) }}">
                <div class="card h-100 border-0 shadow-sm category-card text-center p-4">
                    <div class="icon-wrapper {{ $colorClass }}">
                        <i class="bi {{ $category->icon }}"></i>
                    </div>
                    <h4 class="category-name">{{ $category->name }}</h4>
                    <p class="card-text text-muted small">{{ Str::limit($category->description, 120) }}</p>
                    <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-sheba-outline mt-2">
                        <i class="bi bi-eye"></i> View Services
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i class="bi bi-grid"></i>
        <h5>No Categories Available</h5>
        <p>We're adding new service categories. Check back soon!</p>
        <a href="{{ route('home') }}" class="btn btn-sheba">
            <i class="bi bi-house"></i> Back to Home
        </a>
    </div>
@endif
@endsection
