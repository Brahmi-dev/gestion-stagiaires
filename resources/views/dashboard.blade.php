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

{{-- ── Graphes ── --}}
<div class="two-col-grid my-4">

    {{-- Donut — Répartition des stages --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">📊 Répartition des stages</span>
        </div>
        <div class="card-body d-flex justify-content-center align-items-center" style="height:260px">
            <canvas id="chartStatuts" style="max-height:240px"></canvas>
        </div>
    </div>

    {{-- Bar — Stages par mois --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">📈 Stages par mois</span>
        </div>
        <div class="card-body d-flex justify-content-center align-items-center" style="height:260px">
            <canvas id="chartMois" style="max-height:240px;width:100%"></canvas>
        </div>
    </div>

</div>

{{-- Derniers stages --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Derniers stages ajoutés</span>
        <a href="{{ route('stagiaires.index') }}" class="btn btn-primary btn-sm">+ Nouveau stage</a>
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
                    <div class="d-flex gap-1">
                        <a href="{{ route('stages.show', $stage) }}" class="btn btn-sm btn-ghost" title="Voir">
                            <i class="bi bi-eye"></i> Voir
                        </a>
                        @if($stage->statut === 'termine')
                            <a href="{{ route('stages.attestation', $stage) }}"
                               class="btn btn-sm btn-gold" target="_blank" title="Attestation PDF">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        @else
                            <button class="btn btn-sm btn-gold" disabled style="opacity:.4;cursor:not-allowed"
                                    title="Stage {{ $stage->statut === 'en_attente' ? 'en attente' : 'en cours' }}">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="empty">Aucun stage pour l'instant.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ── Donut : Répartition des statuts ──
new Chart(document.getElementById('chartStatuts'), {
    type: 'doughnut',
    data: {
        labels: ['En attente', 'En cours', 'Terminés', 'Annulés'],
        datasets: [{
            data: [
                {{ $totalStages - $stagesEnCours - $stagesTermines - ($stagesAnnules ?? 0) }},
                {{ $stagesEnCours }},
                {{ $stagesTermines }},
                {{ $stagesAnnules ?? 0 }}
            ],
            backgroundColor: ['#c9a84c', '#0891b2', '#1a7a4a', '#dc2626'],
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { family: 'Segoe UI', size: 12 }, padding: 16 }
            }
        },
        cutout: '65%',
    }
});

// ── Bar : Stages par mois ──
new Chart(document.getElementById('chartMois'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($stagesParMois->pluck('mois')) !!},
        datasets: [{
            label: 'Stages',
            data: {!! json_encode($stagesParMois->pluck('total')) !!},
            backgroundColor: '#1b2a4a',
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, font: { family: 'Segoe UI', size: 11 } },
                grid: { color: '#f1f5f9' }
            },
            x: {
                ticks: { font: { family: 'Segoe UI', size: 11 } },
                grid: { display: false }
            }
        }
    }
});
</script>
@endpush
@endsection