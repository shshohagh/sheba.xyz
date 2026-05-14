@extends('layouts.app')

@section('title', 'All Categories')

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Categories</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0"><i class="bi bi-grid"></i> All Categories</h1>
</div>

@if($categories->count() > 0)
    <div class="row g-4">
        @foreach($categories as $category)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm category-card">
                    <div class="card-body text-center p-4">
                        <div class="category-icon mb-3">
                            <i class="bi {{ $category->icon }} display-1 text-primary"></i>
                        </div>
                        <h3 class="card-title h4">{{ $category->name }}</h3>
                        <p class="card-text text-muted">{{ Str::limit($category->description, 120) }}</p>
                        <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-primary">
                            <i class="bi bi-eye"></i> View Services
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-grid display-1 text-muted"></i>
        <p class="lead text-muted mt-3">No categories available at the moment.</p>
    </div>
@endif
@endsection

@push('styles')
<style>
    .category-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .category-icon {
        line-height: 1;
    }
</style>
@endpush
