@if($stagiaires->count() > 0)
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead style="background:#F8FAFC">
            <tr>
                <th class="ps-4 py-3 text-uppercase small fw-bold text-muted">Stagiaire</th>
                <th class="py-3 text-uppercase small fw-bold text-muted">CIN</th>
                <th class="py-3 text-uppercase small fw-bold text-muted">Établissement</th>
                <th class="py-3 text-uppercase small fw-bold text-muted">Spécialité</th>
                <th class="py-3 text-uppercase small fw-bold text-muted">Niveau</th>
                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Statut</th>
                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Stages</th>
                <th class="py-3 text-uppercase small fw-bold text-muted text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stagiaires as $stagiaire)
            @php $st = \App\Models\Stagiaire::$statuts[$stagiaire->statut]; @endphp
            <tr class="border-top">
                <td class="ps-4 py-3">
                    <div class="fw-semibold">{{ $stagiaire->nom }} {{ $stagiaire->prenom }}</div>
                    <small class="text-muted">{{ $stagiaire->email }}</small>
                </td>
                <td><span class="badge bg-light text-dark border fw-normal">{{ $stagiaire->cin }}</span></td>
                <td>{{ $stagiaire->etablissement }}</td>
                <td>{{ $stagiaire->specialite }}</td>
                <td>
                    <span class="badge" style="background:#E8F0FB;color:#1B3A6B">
                        {{ strtoupper($stagiaire->niveau) }}
                    </span>
                </td>
                <td class="text-center">
                    <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                </td>
                <td class="text-center">
                    <span class="badge rounded-pill {{ $stagiaire->stages->count() > 0 ? 'bg-primary' : 'bg-secondary' }}">
                        {{ $stagiaire->stages->count() }}
                    </span>
                </td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary btn-show-stagiaire"
                                data-id="{{ $stagiaire->id }}" title="Voir">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-outline-warning btn-edit-stagiaire"
                                data-id="{{ $stagiaire->id }}" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('stagiaires.destroy', $stagiaire) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce stagiaire ?')">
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

@if($stagiaires->hasMorePages())
<div class="text-center py-3 border-top">
    <button id="voir-plus-btn" class="btn btn-outline-primary px-5"
            data-limit="{{ $stagiaires->perPage() + 10 }}">
        <i class="bi bi-chevron-down me-1"></i> Voir plus
        <span class="text-muted small ms-1">({{ $stagiaires->total() - $stagiaires->count() }} restant(s))</span>
    </button>
</div>
@endif

@else
<div class="text-center py-5 text-muted">
    <i class="bi bi-search" style="font-size:3rem;opacity:0.3"></i>
    <p class="mt-3 mb-0">Aucun stagiaire trouvé</p>
    <small>Essayez avec d'autres termes de recherche</small>
</div>
@endif