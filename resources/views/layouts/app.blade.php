<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Sheba.xyz')) - {{ config('app.name', 'Sheba.xyz') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top navbar-sheba">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-building"></i> Sheba.xyz
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><i class="bi bi-grid"></i> Categories</a>
                    </li>
                </ul>
                <ul class="navbar-nav align-items-center gap-1">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}"><i class="bi bi-calendar-check"></i> My Bookings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: var(--sheba-gradient); color: #fff; font-size: 0.8rem; font-weight: 700;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius: var(--sheba-radius-sm);">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('bookings.index') }}"><i class="bi bi-calendar-check me-2"></i> My Bookings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-sheba btn-sm px-3" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sheba-outline btn-sm px-3" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container py-4">
            @if (session('success'))
                <div class="alert-sheba alert-sheba-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert-sheba alert-sheba-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer class="footer-sheba">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="brand"><i class="bi bi-building"></i> Sheba.xyz</h5>
                    <p class="small" style="color: rgba(255,255,255,0.5);">Your trusted service marketplace. Find the best professionals for all your needs.</p>
                    <div class="social-links d-flex gap-2 mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                        <li class="mb-2"><a href="{{ route('categories.index') }}">Categories</a></li>
                        <li class="mb-2"><a href="#how-it-works">How It Works</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled small" style="color: rgba(255,255,255,0.6);">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> support@sheba.xyz</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> +880 1700-000000</li>
                        <li><i class="bi bi-geo-alt me-2"></i> Dhaka, Bangladesh</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>For Providers</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('register') }}">Become a Provider</a></li>
                        <li class="mb-2"><a href="#">Partner With Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
                <span>&copy; {{ date('Y') }} Sheba.xyz. All rights reserved.</span>
                <span class="small" style="color: rgba(255,255,255,0.4);">Made with <i class="bi bi-heart-fill" style="color: var(--sheba-accent);"></i> in Bangladesh</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
