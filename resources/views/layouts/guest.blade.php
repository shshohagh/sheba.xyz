<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Sheba.xyz'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card auth-card animate-scale">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <a href="{{ route('home') }}" class="text-decoration-none">
                                    <div class="auth-brand"><i class="bi bi-building"></i> Sheba.xyz</div>
                                </a>
                                <div class="sheba-divider"></div>
                                <p class="auth-subtitle">@yield('subtitle', 'Your trusted service marketplace')</p>
                            </div>
                            @if (session('success'))
                                <div class="alert-sheba alert-sheba-success mb-3">
                                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert-sheba alert-sheba-danger mb-3">
                                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $errors->first() }}
                                </div>
                            @endif
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
