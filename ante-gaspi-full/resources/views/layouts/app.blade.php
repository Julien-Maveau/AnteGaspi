<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ante Gaspi') — Ante Gaspi</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Ante Gaspi CSS -->
    <link href="{{ asset('css/ante-gaspi.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>

{{-- ═══ NAVBAR ═══════════════════════════════════════════════════════ --}}
<nav class="ag-navbar navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-leaf-fill me-1"></i>Ante Gaspi
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-center gap-1">

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-grid-1x2-fill me-1"></i>{{ __('messages.dashboard') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('predictions.*') ? 'active' : '' }}"
                           href="{{ route('predictions.index') }}">
                            <i class="bi bi-graph-up-arrow me-1"></i>{{ __('messages.predictions') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}"
                           href="{{ route('stock.index') }}">
                            <i class="bi bi-box-seam me-1"></i>{{ __('messages.stock') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}"
                           href="{{ route('calendar.index') }}">
                            <i class="bi bi-calendar3 me-1"></i>{{ __('messages.calendar') }}
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                           href="{{ route('admin.users.index') }}">
                            <i class="bi bi-shield-check me-1"></i>{{ __('messages.admin') }}
                        </a>
                    </li>
                    @endif

                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->store?->name }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        <i class="bi bi-box-arrow-right me-1"></i>{{ __('messages.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('messages.login') }}
                        </a>
                    </li>
                @endauth

                <li class="nav-item lang-switcher ms-2">
                    <a href="{{ route('lang.switch', 'fr') }}"
                       class="{{ app()->getLocale() === 'fr' ? 'active-lang' : '' }}">FR</a>
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="{{ app()->getLocale() === 'en' ? 'active-lang' : '' }}">EN</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ═══ SIDEBAR (seulement si authentifié) ═════════════════════════ --}}
@auth
<div class="ag-sidebar d-none d-lg-block">
    <p class="sidebar-title">Navigation</p>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <span class="icon"><i class="bi bi-grid-1x2-fill"></i></span> {{ __('messages.dashboard') }}
        </a>
        <a class="nav-link {{ request()->routeIs('predictions.*') ? 'active' : '' }}" href="{{ route('predictions.index') }}">
            <span class="icon"><i class="bi bi-graph-up-arrow"></i></span> {{ __('messages.predictions') }}
        </a>
        <a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">
            <span class="icon"><i class="bi bi-box-seam"></i></span> {{ __('messages.stock') }}
        </a>
        <a class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" href="{{ route('calendar.index') }}">
            <span class="icon"><i class="bi bi-calendar3"></i></span> {{ __('messages.calendar') }}
        </a>
        <a class="nav-link {{ request()->routeIs('support') ? 'active' : '' }}" href="{{ route('support') }}">
            <span class="icon"><i class="bi bi-headset"></i></span> {{ __('messages.support') }}
        </a>
        <a class="nav-link" href="{{ route('import.index') }}">
            <span class="icon"><i class="bi bi-upload"></i></span> Import CSV
        </a>
    </nav>

    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
    <p class="sidebar-title mt-3">Administration</p>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <span class="icon"><i class="bi bi-people"></i></span> Utilisateurs
        </a>
        <a class="nav-link {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}" href="{{ route('admin.stores.index') }}">
            <span class="icon"><i class="bi bi-shop"></i></span> Magasins
        </a>
    </nav>
    @endif
</div>
@endauth

{{-- ═══ CONTENU PRINCIPAL ═══════════════════════════════════════════ --}}
<main class="{{ auth()->check() ? 'ag-main' : '' }}">

    {{-- Alertes flash --}}
    @if(session('success'))
        <div class="ag-alert ag-alert-success alert alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="ag-alert ag-alert-danger alert alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

{{-- ═══ FOOTER ═══════════════════════════════════════════════════════ --}}
<footer class="ag-footer">
    © {{ date('Y') }} <strong>Ante Gaspi</strong> —
    <em>Anticiper aujourd'hui pour ne plus gaspiller demain</em> |
    <a href="{{ route('support') }}">Contact</a>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

@stack('scripts')
</body>
</html>
