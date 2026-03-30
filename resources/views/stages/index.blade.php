@extends('layouts.app')
@section('title', 'Stages')

@section('content')

<div class="container-fluid px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color:#1B3A6B">Stages</h2>
            <small class="text-muted" id="count-label">{{ $stages->total() }} stage(s) enregistré(s)</small>
        </div>
        <a href="{{ route('stagiaires.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nouveau Stage
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="text" id="search-input" class="form-control form-control-lg"
                           placeholder="🔍  Rechercher nom, CIN, service..." autocomplete="off">
                </div>
                <div class="col-md-4">
                    <select id="statut-filter" class="form-select form-select-lg">
                        <option value="">Tous les statuts</option>
                        @foreach($statuts as $val => $info)
                            <option value="{{ $val }}">{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <small class="text-muted mt-1 d-block" id="results-count"></small>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div id="table-container">
            @include('stages._table', ['stages' => $stages])
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════
     MODAL — Voir Stage
══════════════════════════════════════ --}}
<div class="modal fade" id="modalShowStage" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold">
                    <i class="bi bi-eye me-2"></i>Détails du Stage
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modal-show-content">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                </div>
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

{{-- ══════════════════════════════════════
     MODAL — Modifier Stage
══════════════════════════════════════ --}}
<div class="modal fade" id="modalEditStage" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold">
                    <i class="bi bi-pencil me-2"></i>Modifier le Stage
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modal-edit-content">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const searchInput    = document.getElementById('search-input');
    const statutFilter   = document.getElementById('statut-filter');
    const tableContainer = document.getElementById('table-container');
    const resultsCount   = document.getElementById('results-count');
    const countLabel     = document.getElementById('count-label');
    let timer = null;

    function doSearch() {
        const search = searchInput.value.trim();
        const statut = statutFilter.value;
        resultsCount.textContent = 'Recherche...';
        const params = new URLSearchParams();
        if (search) params.set('search', search);
        if (statut) params.set('statut', statut);
        params.set('ajax', '1');
        fetch(`{{ route('stages.index') }}?${params.toString()}`, {
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(r => r.json())
        .then(data => {
            tableContainer.innerHTML = data.html;
            countLabel.textContent = data.total + ' stage(s) enregistré(s)';
            resultsCount.textContent = (search || statut) ? data.total + ' résultat(s) trouvé(s)' : '';
        });
    }

    // Voir plus + Voir + Modifier
    document.addEventListener('click', function(e) {

        // Voir plus
        if (e.target.closest('#voir-plus-btn')) {
            const btn = e.target.closest('#voir-plus-btn');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Chargement...';
            btn.disabled = true;
            const params = new URLSearchParams();
            if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
            if (statutFilter.value) params.set('statut', statutFilter.value);
            params.set('limit', btn.dataset.limit);
            params.set('ajax', '1');
            fetch(`{{ route('stages.index') }}?${params.toString()}`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.json())
            .then(data => {
                tableContainer.innerHTML = data.html;
                countLabel.textContent = data.total + ' stage(s) enregistré(s)';
            });
        }

        // Bouton Voir 👁
        if (e.target.closest('.btn-show-stage')) {
            const btn      = e.target.closest('.btn-show-stage');
            const stageId  = btn.dataset.id;
            const content  = document.getElementById('modal-show-content');
            const attBtn   = document.getElementById('modal-attestation-btn');

            content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
            new bootstrap.Modal(document.getElementById('modalShowStage')).show();

            fetch(`/stages/${stageId}/modal`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.json())
            .then(data => {
                content.innerHTML = data.html;
                if (data.attestation_url) {
                    attBtn.href = data.attestation_url;
                    attBtn.classList.remove('d-none');
                } else {
                    attBtn.classList.add('d-none');
                }
            });
        }

        // Bouton Modifier ✏
        if (e.target.closest('.btn-edit-stage')) {
            const btn     = e.target.closest('.btn-edit-stage');
            const stageId = btn.dataset.id;
            const content = document.getElementById('modal-edit-content');

            content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
            new bootstrap.Modal(document.getElementById('modalEditStage')).show();

            fetch(`/stages/${stageId}/edit-modal`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.text())
            .then(html => { content.innerHTML = html; });
        }

    });

    searchInput.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(doSearch, 350); });
    statutFilter.addEventListener('change', () => { clearTimeout(timer); doSearch(); });
})();
</script>
@endsection