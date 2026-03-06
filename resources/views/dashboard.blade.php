{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tableau de bord</h1>
    <p class="page-sub">Vue d'ensemble — Faculté des Sciences d'Oujda</p>
</div>

{{-- Statistiques --}}
<div class="stats-grid">
    <div class="stat-card" style="border-top-color:#1b2a4a">
        <div class="stat-num">{{ $totalStagiaires }}</div>
        <div class="stat-label">Stagiaires</div>
    </div>
    <div class="stat-card" style="border-top-color:#1d4ed8">
        <div class="stat-num">{{ $totalStages }}</div>
        <div class="stat-label">Stages Total</div>
    </div>
    <div class="stat-card" style="border-top-color:#0891b2">
        <div class="stat-num">{{ $stagesEnCours }}</div>
        <div class="stat-label">En cours</div>
    </div>
    <div class="stat-card" style="border-top-color:#1a7a4a">
        <div class="stat-num">{{ $stagesTermines }}</div>
        <div class="stat-label">Terminés</div>
    </div>
    <div class="stat-card" style="border-top-color:#c9a84c">
        <div class="stat-num">{{ $attestations }}</div>
        <div class="stat-label">Attestations</div>
    </div>
</div>

{{-- Derniers stages --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Derniers stages ajoutés</span>
        <a href="{{ route('stages.create') }}" class="btn btn-primary btn-sm">+ Nouveau stage</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Stagiaire</th>
                <th>Service</th>
                <th>Période</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($derniersStages as $stage)
            <tr>
                <td>
                    <strong>{{ $stage->stagiaire->prenom }} {{ $stage->stagiaire->nom }}</strong><br>
                    <small>{{ $stage->stagiaire->cin }}</small>
                </td>
                <td>{{ $stage->service }}</td>
                <td style="font-size:12px">
                    {{ $stage->date_debut->format('d/m/Y') }}<br>
                    {{ $stage->date_fin->format('d/m/Y') }}
                </td>
                <td>
                    @php $s = \App\Models\Stage::$statuts[$stage->statut] @endphp
                    <span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span>
                </td>
                <td>
                    <a href="{{ route('stages.show', $stage) }}" class="btn btn-sm btn-ghost">Voir</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="empty">Aucun stage pour l'instant.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
