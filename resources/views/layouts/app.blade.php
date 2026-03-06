<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion de Stage') — FSO Oujda</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <span class="brand-icon">🎓</span>
        <div>
            <div class="brand-title">Gestion de Stage</div>
            <div class="brand-sub">Faculté des Sciences — Oujda</div>
        </div>
    </div>

    <div class="navbar-links">
        <a href="{{ route('dashboard') }}"        class="{{ request()->routeIs('dashboard')      ? 'active' : '' }}">📊 Tableau de bord</a>
        <a href="{{ route('stagiaires.index') }}"  class="{{ request()->routeIs('stagiaires.*')   ? 'active' : '' }}">👤 Stagiaires</a>
        <a href="{{ route('stages.index') }}"      class="{{ request()->routeIs('stages.*')       ? 'active' : '' }}">📁 Stages</a>
    </div>

    <div class="navbar-user">
        <span class="navbar-username">
            👤 {{ auth()->user()->name }}
            <span class="navbar-role">Admin</span>
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">🚪 Déconnexion</button>
        </form>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif
    @yield('content')
</div>

</body>
</html>
