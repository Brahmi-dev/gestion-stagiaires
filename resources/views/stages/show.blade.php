{{-- resources/views/stages/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Fiche Stage')

@section('content')
@php $st = \App\Models\Stage::$statuts[$stage->statut] @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Stage — {{ $stage->stagiaire->prenom }} {{ $stage->stagiaire->nom }}</h1>
        <p class="page-sub">{{ $stage->service }}</p>
    </div>
    <div class="action-group">
        <a href="{{ route('stages.edit', $stage) }}" class="btn btn-ghost">✏ Modifier</a>
        @if($stage->statut === 'termine')
            <a href="{{ route('stages.attestation', $stage) }}" class="btn btn-gold" target="_blank">
                📄 Générer Attestation PDF
            </a>
        @else
            <span class="btn btn-gold" style="opacity:.4;cursor:not-allowed" title="Marquer le stage 'Terminé' d'abord">
                📄 Attestation (stage non terminé)
            </span>
        @endif
    </div>
</div>

<div class="two-col-grid">

    <div class="card">
        <div class="card-header"><span class="card-title">Détails du stage</span></div>
        <div class="card-body">
            @foreach([
                'Service'      => $stage->service,
                'Département'  => $stage->departement ?? '—',
                'Encadrant'    => $stage->encadrant   ?? '—',
                'Date début'   => $stage->date_debut->format('d/m/Y'),
                'Date fin'     => $stage->date_fin->format('d/m/Y'),
                'Durée'        => $stage->duree_semaines . ' semaine(s) — ' . $stage->duree_lettres,
                'Statut'       => $stage->statut_label,
                'Observations' => $stage->observations ?? '—',
            ] as $label => $value)
            <div class="info-row">
                <span class="info-label">{{ $label }}</span>
                <span class="info-value">{{ $value }}</span>
            </div>
            @endforeach
            @if($stage->date_attestation)
            <div class="info-row">
                <span class="info-label">Attestation</span>
                <span class="info-value" style="color:#1a7a4a">
                    ✓ Générée le {{ $stage->date_attestation->format('d/m/Y') }}
                </span>
            </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Stagiaire</span></div>
        <div class="card-body">
            @foreach([
                'Nom complet'   => $stage->stagiaire->prenom . ' ' . $stage->stagiaire->nom,
                'CIN'           => $stage->stagiaire->cin,
                'Niveau'        => $stage->stagiaire->niveau_label,
                'Spécialité'    => $stage->stagiaire->specialite,
                'Établissement' => $stage->stagiaire->etablissement,
                'Année'         => $stage->stagiaire->annee_etude,
            ] as $label => $value)
            <div class="info-row">
                <span class="info-label">{{ $label }}</span>
                <span class="info-value">{{ $value }}</span>
            </div>
            @endforeach
        </div>
        <div style="padding:16px 20px;border-top:1px solid #e2e8f0">
            <a href="{{ route('stagiaires.show', $stage->stagiaire) }}" class="btn btn-ghost btn-sm">
                Voir la fiche complète →
            </a>
        </div>
    </div>

</div>
@endsection
