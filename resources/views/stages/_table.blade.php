 
@if($stages->count() > 0)
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead style="background:#F8FAFC">
            <tr>
                <th class="ps-4 py-3 text-uppercase small fw-bold text-muted">Stagiaire</th>
                <th class="py-3 text-uppercase small fw-bold text-muted">Service</th>
                <th class="py-3 text-uppercase small fw-bold text-muted">Période</th>
                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Durée</th>
                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Statut</th>
                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Attestation</th>
                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stages as $stage)
            @php $st = \App\Models\Stage::$statuts[$stage->statut]; @endphp
            <tr class="border-top">
                <td class="ps-4 py-3">
                    <div class="fw-semibold">{{ $stage->stagiaire->nom }} {{ $stage->stagiaire->prenom }} </div>
                    <small class="text-muted">{{ $stage->stagiaire->cin }}</small>
                </td>
                <td>
                    {{ $stage->service }}<br>
                    @if($stage->encadrant)
                        <small class="text-muted">{{ $stage->encadrant }}</small>
                    @endif
                </td>
                <td style="font-size:13px;font-family:monospace">
                    {{ $stage->date_debut->format('d/m/Y') }}<br>
                    {{ $stage->date_fin->format('d/m/Y') }}
                </td>
                <td class="text-center fw-bold">{{ $stage->duree_semaines }}w</td>
                <td class="text-center">
                    <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                </td>
                <td class="text-center">
                    @if($stage->date_attestation)
                        <span style="color:#1a7a4a;font-size:11px">✓ {{ $stage->date_attestation->format('d/m/Y') }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
    <button class="btn btn-outline-primary btn-show-stage" data-id="{{ $stage->id }}" title="Voir">
        <i class="bi bi-eye"></i>
    </button>
    <button class="btn btn-outline-warning btn-edit-stage" data-id="{{ $stage->id }}" title="Modifier">
        <i class="bi bi-pencil"></i>
    </button>
    @if($stage->statut === 'termine')
        <a href="{{ route('stages.attestation', $stage) }}"
           class="btn btn-outline-success" target="_blank" title="Attestation PDF">
            <i class="bi bi-file-earmark-pdf"></i>
        </a>
    @endif
    <form method="POST" action="{{ route('stages.destroy', $stage) }}"
          onsubmit="return confirm('Supprimer ce stage ?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger" title="Supprimer">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@if($stages->hasMorePages())
<div class="text-center py-3 border-top">
    <button id="voir-plus-btn" class="btn btn-outline-primary px-5"
            data-limit="{{ $stages->perPage() + 10 }}">
        <i class="bi bi-chevron-down me-1"></i>
        Voir plus
        <span class="text-muted small ms-1">({{ $stages->total() - $stages->count() }} restant(s))</span>
    </button>
</div>
@endif
@else
<div class="text-center py-5 text-muted">
    <i class="bi bi-search" style="font-size:3rem;opacity:0.3"></i>
    <p class="mt-3 mb-0">Aucun stage trouvé</p>
    <small>Essayez avec d'autres termes de recherche</small>
</div>
@endif