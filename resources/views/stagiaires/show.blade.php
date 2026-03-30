@extends('layouts.app')
@section('title', $stagiaire->prenom . ' ' . $stagiaire->nom)

@section('content')
@php $st = \App\Models\Stagiaire::$statuts[$stagiaire->statut]; @endphp

<div class="container-fluid px-4 py-3">

    {{-- ── Page Header ── --}}
    <div class="page-header mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h1 class="page-title mb-0">{{ $stagiaire->prenom }} {{ $stagiaire->nom }}</h1>
            </div>
            <p class="page-sub ms-4 ps-2">
                CIN : <strong>{{ $stagiaire->cin }}</strong>
                &nbsp;•&nbsp;
                <span class="badge
                    @if($stagiaire->statut === 'accepte') badge-success
                    @elseif($stagiaire->statut === 'refuse') badge-danger
                    @else badge-warning @endif">
                    {{ $st['label'] }}
                </span>
            </p>
        </div>

        
    </div>

    {{-- ── Deux colonnes ── --}}
    <div class="two-col-grid mb-4">

        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="bi bi-person-fill me-2" style="color:var(--navy)"></i>
                    Informations personnelles
                </span>
            </div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">Prénom</span><span class="info-value">{{ $stagiaire->prenom }}</span></div>
                <div class="info-row"><span class="info-label">Nom</span><span class="info-value">{{ $stagiaire->nom }}</span></div>
                <div class="info-row">
                    <span class="info-label">CIN</span>
                    <span class="info-value"><code style="background:#f1f5f9;padding:2px 8px;border-radius:4px;font-size:13px">{{ $stagiaire->cin }}</code></span>
                </div>
                <div class="info-row"><span class="info-label">Email</span><span class="info-value">{{ $stagiaire->email ?: '—' }}</span></div>
                <div class="info-row"><span class="info-label">Téléphone</span><span class="info-value">{{ $stagiaire->telephone ?: '—' }}</span></div>
                <div class="info-row">
                    <span class="info-label">Statut</span>
                    <span class="info-value">
                        <span class="badge @if($stagiaire->statut==='accepte') badge-success @elseif($stagiaire->statut==='refuse') badge-danger @else badge-warning @endif">
                            {{ $st['label'] }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="bi bi-mortarboard-fill me-2" style="color:var(--green)"></i>
                    Formation
                </span>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Niveau</span>
                    <span class="info-value"><span class="badge badge-info">{{ \App\Models\Stagiaire::$niveaux[$stagiaire->niveau] ?? $stagiaire->niveau }}</span></span>
                </div>
                <div class="info-row"><span class="info-label">Spécialité</span><span class="info-value">{{ $stagiaire->specialite ?: '—' }}</span></div>
                <div class="info-row"><span class="info-label">Établissement</span><span class="info-value">{{ $stagiaire->etablissement ?: '—' }}</span></div>
                <div class="info-row"><span class="info-label">Année d'étude</span><span class="info-value">{{ $stagiaire->annee_etude ?: '—' }}</span></div>
            </div>
        </div>

    </div>

    {{-- ── Stages Table ── --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i class="bi bi-briefcase-fill me-2" style="color:var(--gold)"></i>
                Stages ({{ $stagiaire->stages->count() }})
            </span>
        </div>

        @if($stagiaire->stages->count() === 0)
            <div class="empty">Aucun stage enregistré pour ce stagiaire.</div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Département</th>
                        <th>Encadrant</th>
                        <th>Période</th>
                        <th>Statut</th>
                        <th>Actions</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($stagiaire->stages as $stage)
                    @php $ss = \App\Models\Stage::$statuts[$stage->statut]; @endphp
                    <tr>
                        <td><strong>{{ $stage->service }}</strong></td>
                        <td>{{ $stage->departement ?: '—' }}</td>
                        <td>{{ $stage->encadrant ?: '—' }}</td>
                        <td style="font-size:12px;white-space:nowrap">
                            {{ $stage->date_debut->format('d/m/Y') }}
                            <span class="text-muted mx-1">→</span>
                            {{ $stage->date_fin->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge
                                @if($stage->statut==='en_cours') badge-info
                                @elseif($stage->statut==='termine') badge-success
                                @elseif($stage->statut==='annule') badge-danger
                                @else badge-warning @endif">
                                {{ $ss['label'] }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                
                                {{-- Attestation --}}
                                @if($stage->statut === 'terminé')
                                    <a href="{{ route('stages.attestation', $stage) }}"
                                    class="btn btn-sm btn-gold" target="_blank" title="Attestation PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-gold" disabled
                                            style="opacity:.4;cursor:not-allowed"
                                            title="Stage {{ $stage->statut === 'en_attente' ? 'en attente' : 'en cours' }}">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

{{-- ══ Modal Modifier Stagiaire ══ --}}
<div class="modal fade" id="modalEditStagiaire" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold"><i class="bi bi-pencil me-2"></i>Modifier le Stagiaire</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="edit-alert"></div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prénom</label>
                        <input type="text" id="edit-prenom" class="form-control" value="{{ $stagiaire->prenom }}" maxlength="15">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom</label>
                        <input type="text" id="edit-nom" class="form-control" value="{{ $stagiaire->nom }}" maxlength="15">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">CIN</label>
                        <input type="text" id="edit-cin" class="form-control" value="{{ $stagiaire->cin }}" maxlength="15">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Niveau</label>
                        <select id="edit-niveau" class="form-select">
                            @foreach(['technicien_specialise'=>'Technicien Spécialisé','licence'=>'Licence','master'=>'Master','ingenieur'=>'Ingénieur','doctorat'=>'Doctorat'] as $val=>$label)
                            <option value="{{ $val }}" {{ $stagiaire->niveau==$val?'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Statut</label>
                        <select id="edit-statut" class="form-select">
                            <option value="en_attente" {{ $stagiaire->statut=='en_attente'?'selected':'' }}>⏳ En attente</option>
                            <option value="accepte"    {{ $stagiaire->statut=='accepte'?'selected':'' }}>✅ Accepté</option>
                            <option value="refuse"     {{ $stagiaire->statut=='refuse'?'selected':'' }}>❌ Refusé</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" id="edit-email" class="form-control" value="{{ $stagiaire->email }}" maxlength="50">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" id="edit-telephone" class="form-control" value="{{ $stagiaire->telephone }}" maxlength="20">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Année d'étude</label>
                        <input type="text" id="edit-annee" class="form-control" value="{{ $stagiaire->annee_etude }}" maxlength="20">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Spécialité</label>
                        <input type="text" id="edit-specialite" class="form-control" value="{{ $stagiaire->specialite }}" maxlength="50">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Établissement</label>
                        <input type="text" id="edit-etablissement" class="form-control" value="{{ $stagiaire->etablissement }}" maxlength="100">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary px-4" id="btn-save-stagiaire">
                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══ Modal Ajouter Stage ══ --}}
<div class="modal fade" id="modalAddStage" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold"><i class="bi bi-plus-lg me-2"></i>Nouveau Stage</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="add-stage-alert"></div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Stagiaire</label>
                        <input type="text" class="form-control"
                               value="{{ $stagiaire->prenom }} {{ $stagiaire->nom }} — {{ $stagiaire->cin }}"
                               readonly style="background:#f8fafc">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Service <span class="text-danger">*</span></label>
                        <input type="text" id="stage-service" class="form-control" placeholder="Ex: Service Informatique" maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Département</label>
                        <input type="text" id="stage-departement" class="form-control" placeholder="Ex: DSI" maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Encadrant</label>
                        <input type="text" id="stage-encadrant" class="form-control" placeholder="Ex: M. Hassan Benali" maxlength="100">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date début <span class="text-danger">*</span></label>
                        <input type="date" id="stage-debut" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date fin <span class="text-danger">*</span></label>
                        <input type="date" id="stage-fin" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Observations</label>
                        <textarea id="stage-observations" class="form-control" rows="3" placeholder="Remarques..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary px-4" id="btn-save-stage">
                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══ Modal Voir Stage ══ --}}
<div class="modal fade" id="modalShowStage" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold"><i class="bi bi-eye me-2"></i>Détails du Stage</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modal-show-stage-content">
                <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="#" id="modal-attestation-btn" class="btn btn-success d-none" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Attestation PDF
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ══ Modal Modifier Stage ══ --}}
<div class="modal fade" id="modalEditStage" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold"><i class="bi bi-pencil me-2"></i>Modifier le Stage</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modal-edit-stage-content">
                <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@endpush
@endsection
