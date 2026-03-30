<!DOCTYPE html>
<html lang="fr">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion de Stage') — FSO Oujda</title>
    <link rel="icon" href="{{ asset('fso.ico') }}" type="image/x-icon">
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background:#F8FAFC"> 

@if(!isset($hideNavbar))
<nav class="navbar fixed-top">
    <div class="navbar-brand">
        <span class="brand-icon">
            <img src="{{ asset('fso.ico') }}" width="30" height="30">
        </span>
        <div>
            <div class="brand-title ">Gestion de Stage</div>
            <div class="brand-sub">Faculté des Sciences — Oujda</div>
        </div>
    </div>

    <div class="navbar-links">
        <a href="{{ route('dashboard') }}"       class="{{ request()->routeIs('dashboard')    ? 'active' : '' }}">Tableau de bord</a>
        <a href="{{ route('stagiaires.index') }}" class="{{ request()->routeIs('stagiaires.*') ? 'active' : '' }}">Stagiaires</a>
        <a href="{{ route('stages.index') }}"     class="{{ request()->routeIs('stages.*')     ? 'active' : '' }}">Stages</a>
    </div>

    <div class="navbar-user">
        <span class="navbar-username">
            👤 {{ auth()->user()->name }}
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Déconnexion</button>
        </form>
    </div>
</nav>

@endif
<div class="container-fluid px-4 py-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>