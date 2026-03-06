{{-- resources/views/stagiaires/show.blade.php --}}
@extends('layouts.app')
@section('title', $stagiaire->nom_complet)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $stagiaire->prenom }} {{ $stagiaire->nom }}</h1>
        <p class="page-sub">CIN : {{ $stagiaire->cin }}</p>
    </div>
    <div class="action-group">
        <a href="{{ route('stagiaires.edit', $stagiaire) }}" class="btn btn-ghost">✏ Modifier</a>
        <a href="{{ route('stages.create') }}?stagiaire_id={{ $stagiaire->id }}" class="btn btn-primary">+ Stage</a>
    </div>
</div>

<div class="two-col-grid">

    {{-- Fiche stagiaire --}}
    <div class="card">
        <div class="card-header"><span class="card-title">Informations personnelles</span></div>
        <div class="card-body">
            @foreach([
                'Prénom'        => $stagiaire->prenom,
                'Nom'           => $stagiaire->nom,
                'CIN'           => $stagiaire->cin,
                'Email'         => $stagiaire->email ?? '—',
                'Téléphone'     => $stagiaire->telephone ?? '—',
                'Spécialité'    => $stagiaire->specialite,
                'Établissement' => $stagiaire->etablissement,
                'Année'         => $stagiaire->annee_etude,
                'Niveau'        => $stagiaire->niveau_label,
            ] as $label => $value)
            <div class="info-row">
                <span class="info-label">{{ $label }}</span>
                <span class="info-value">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Stages du stagiaire --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Stages ({{ $stagiaire->stages->count() }})</span>
        </div>
        @forelse($stagiaire->stages as $stage)
        <div class="stage-row">
            <div class="stage-service">{{ $stage->service }}</div>
            <div class="stage-dates">
                {{ $stage->date_debut->format('d/m/Y') }} → {{ $stage->date_fin->format('d/m/Y') }}
                <small>({{ $stage->duree_semaines }} sem.)</small>
            </div>
            @php $st = \App\Models\Stage::$statuts[$stage->statut] @endphp
            <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
            <div class="stage-actions">
                <a href="{{ route('stages.show', $stage) }}" class="btn btn-sm btn-ghost">Voir</a>
                @if($stage->statut === 'termine')
                <a href="{{ route('stages.attestation', $stage) }}" class="btn btn-sm btn-gold" target="_blank">📄 PDF</a>
                @endif
            </div>
        </div>
        @empty
        <div class="empty" style="padding:20px">Aucun stage enregistré.</div>
        @endforelse
    </div>

</div>
@endsection
