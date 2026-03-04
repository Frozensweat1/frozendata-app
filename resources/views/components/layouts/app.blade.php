<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $appSettings?->app_name ?? config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @livewireStyles
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('bundles.public') }}">
                @if ($appSettings?->logo_path)
                    <img src="{{ asset('storage/'.$appSettings->logo_path) }}" alt="logo" style="height:32px; width:auto;">
                @endif
                <span>{{ $appSettings?->app_name ?? config('app.name', 'FrozenData') }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#componentNavbar"
                aria-controls="componentNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="componentNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('bundles.public') }}">Browse Bundles</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('agents.register') }}">Become an Agent</a></li>
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @endguest
                    @auth
                        @if (auth()->user()->isAgent())
                            <li class="nav-item"><a class="nav-link" href="{{ route('agent.dashboard') }}">Agent Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('agent.wallet.funding') }}">Fund Wallet</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('agent.wallet.history') }}">Wallet History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('agent.purchase') }}">Buy Bundle</a></li>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard.stats') }}">Admin KPIs</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders') }}">Orders</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.networks') }}">Networks</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.bundles') }}">Bundles</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.agents') }}">Agents</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.settings') }}">Settings</a></li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-action-button type="submit" variant="link" class="nav-link" icon="bi bi-box-arrow-right">
                                    Logout
                                </x-action-button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if ($appSettings?->slogan)
            <div class="alert alert-light border mb-3">
                <strong>{{ $appSettings->slogan }}</strong>
            </div>
        @endif
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        {{ $slot }}
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @livewireScripts
</body>
</html>
