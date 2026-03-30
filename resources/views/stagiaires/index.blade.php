@extends('layouts.app')
@section('title', 'Stagiaires')

@section('content')

<div class="container-fluid px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Stagiaires</h2>
            <small class="text-muted" id="count-label">{{ $stagiaires->total() }} stagiaire(s) enregistré(s)</small>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalStagiaire">
            <i class="bi bi-plus-lg me-1"></i>Nouveau stagiaire
        </button>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="text" id="search-input" class="form-control form-control-lg"
                           placeholder="🔍  Rechercher nom, CIN, établissement, ville..."
                           value="{{ request('search') }}" autocomplete="off">
                </div>
                <div class="col-md-4">
                    <select id="niveau-filter" class="form-select form-select-lg filter-select {{ request('niveau') ? 'filter-active' : '' }}">
                        <option value="">Tous les niveaux</option>
                        <option value="technicien_specialisé" {{ request('niveau') == 'technicien_specialisé' ? 'selected' : '' }}>Technicien Spécialisé</option>
                        <option value="licence" {{ request('niveau') == 'licence' ? 'selected' : '' }}>Licence</option>
                        <option value="master" {{ request('niveau') == 'master' ? 'selected' : '' }}>Master</option>
                        <option value="ingénieur" {{ request('niveau') == 'ingénieur' ? 'selected' : '' }}>Ingénieur</option>
                        <option value="doctorat" {{ request('niveau') == 'doctorat' ? 'selected' : '' }}>Doctorat</option>
                    </select>
                </div>
            </div>
            <small class="text-muted mt-1 d-block" id="results-count"></small>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div id="table-container">
            @include('stagiaires._table', ['stagiaires' => $stagiaires])
        </div>
    </div>

</div>

{{-- ══ MODAL Nouveau Stagiaire ══ --}}
<div class="modal fade" id="modalStagiaire" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold"><i class="bi bi-person-plus me-2"></i>Nouveau Stagiaire</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('stagiaires.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prénom *</label>
                            <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                                   value="{{ old('prenom') }}" placeholder="Amine" required maxlength="15">
                            @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom *</label>
                            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom') }}" placeholder="SALHI" required maxlength="15">
                            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">CIN *</label>
                            <input type="text" name="cin" class="form-control @error('cin') is-invalid @enderror"
                                   value="{{ old('cin') }}" placeholder="F747474" required maxlength="15">
                            @error('cin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Niveau *</label>
                            <select name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                                <option value="">— Choisir —</option>
                                <option value="technicien_specialisé">Technicien Spécialisé</option>
                                <option value="licence">Licence</option>
                                <option value="master">Master</option>
                                <option value="ingénieur">Ingénieur</option>
                                <option value="doctorat">Doctorat</option>
                            </select>
                            @error('niveau')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Statut</label>
                            <select name="statut" class="form-select">
                                <option value="en_attente">⏳ En attente</option>
                                <option value="accepte">✅ Accepté</option>
                                <option value="refuse">❌ Refusé</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="email@example.com" maxlength="50">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" name="telephone" class="form-control"
                                   value="{{ old('telephone') }}" placeholder="06XXXXXXXX" maxlength="20">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Année d'étude *</label>
                            <input type="text" name="annee_etude" class="form-control @error('annee_etude') is-invalid @enderror"
                                   value="{{ old('annee_etude') }}" placeholder="2ème année" required maxlength="20">
                            @error('annee_etude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Spécialité *</label>
                            <input type="text" name="specialite" class="form-control @error('specialite') is-invalid @enderror"
                                   value="{{ old('specialite') }}" placeholder="Développement Digital" required maxlength="50">
                            @error('specialite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Établissement *</label>
                            <input type="text" name="etablissement" class="form-control @error('etablissement') is-invalid @enderror"
                                   value="{{ old('etablissement') }}" placeholder="ISTA Offshoring Oujda" required maxlength="100">
                            @error('etablissement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ville</label>
                            <input type="text" name="ville" class="form-control @error('ville') is-invalid @enderror"
                                   value="{{ old('ville') }}" placeholder="Oujda" required maxlength="50">
                            @error('ville')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══ MODAL Voir Stagiaire ══ --}}
<div class="modal fade" id="modalShowStagiaire" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold"><i class="bi bi-eye me-2"></i>Fiche Stagiaire</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modal-show-stagiaire-content">
                <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="#" id="btn-add-stage-modal" class="btn btn-primary d-none">+ Ajouter un Stage</a>
            </div>
        </div>
    </div>
</div>

{{-- ══ MODAL Modifier Stagiaire ══ --}}
<div class="modal fade" id="modalEditStagiaire" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold"><i class="bi bi-pencil me-2"></i>Modifier Stagiaire</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="modal-edit-stagiaire-content">
                <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
            </div>
        </div>
    </div>
</div>

{{-- ══ MODAL Ajouter Stage ══ --}}
<div class="modal fade" id="modalAddStage" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#1B3A6B">
                <h5 class="modal-title text-white fw-bold">
                    <i class="bi bi-folder-plus me-2"></i>Nouveau Stage
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('stages.store') }}">
                @csrf
                <input type="hidden" name="stagiaire_id" id="modal-stage-stagiaire-id">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date de début <span class="text-danger">*</span></label>
                            <input type="date" name="date_debut" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date de fin <span class="text-danger">*</span></label>
                            <input type="date" name="date_fin" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Service <span class="text-danger">*</span></label>
                            <input type="text" name="service" class="form-control"
                                   placeholder="Service Informatique" required maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Département</label>
                            <input type="text" name="departement" class="form-control"
                                   placeholder="DSI" maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Encadrant</label>
                            <input type="text" name="encadrant" class="form-control"
                                   placeholder="M. / Mme." maxlength="30">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Observations</label>
                            <textarea name="observations" class="form-control" rows="3"
                                      placeholder="Remarques éventuelles..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Enregistrer le Stage
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('modalStagiaire')).show();
    });
</script>
@endif

<script>
(function() {
    const searchInput    = document.getElementById('search-input');
    const niveauFilter   = document.getElementById('niveau-filter');
    const tableContainer = document.getElementById('table-container');
    const resultsCount   = document.getElementById('results-count');
    const countLabel     = document.getElementById('count-label');
    let timer = null;

    function doSearch() {
        const search = searchInput.value.trim();
        const niveau = niveauFilter.value;
        resultsCount.textContent = 'Recherche...';
        const params = new URLSearchParams();
        if (search) params.set('search', search);
        if (niveau) params.set('niveau', niveau);
        params.set('ajax', '1');
        fetch(`{{ route('stagiaires.index') }}?${params.toString()}`, {
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(r => r.json())
        .then(data => {
            tableContainer.innerHTML = data.html;
            countLabel.textContent = data.total + ' stagiaire(s) enregistré(s)';
            resultsCount.textContent = (search || niveau || statut) ? data.total + ' résultat(s) trouvé(s)' : '';
        });
    }

    document.addEventListener('click', function(e) {

        // Voir plus
        if (e.target.closest('#voir-plus-btn')) {
            const btn = e.target.closest('#voir-plus-btn');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Chargement...';
            btn.disabled = true;
            const params = new URLSearchParams();
            if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
            if (niveauFilter.value) params.set('niveau', niveauFilter.value);
            params.set('limit', btn.dataset.limit);
            params.set('ajax', '1');
            fetch(`{{ route('stagiaires.index') }}?${params.toString()}`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.json())
            .then(data => {
                tableContainer.innerHTML = data.html;
                countLabel.textContent = data.total + ' stagiaire(s) enregistré(s)';
            });
        }

        // 👁 Voir Stagiaire
        if (e.target.closest('.btn-show-stagiaire')) {
            const id      = e.target.closest('.btn-show-stagiaire').dataset.id;
            const content = document.getElementById('modal-show-stagiaire-content');
            const addBtn  = document.getElementById('btn-add-stage-modal');
            content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
            addBtn.classList.add('d-none');
            new bootstrap.Modal(document.getElementById('modalShowStagiaire')).show();

            fetch(`/stagiaires/${id}/modal`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.json())
            .then(data => {
                content.innerHTML = data.html;
                if (data.can_add_stage) {
                    addBtn.href = '#';
                    addBtn.dataset.stagiaireId = id;
                    addBtn.onclick = function(e) {
                        e.preventDefault();
                        bootstrap.Modal.getInstance(document.getElementById('modalShowStagiaire')).hide();
                        document.getElementById('modal-stage-stagiaire-id').value = id;
                        setTimeout(() => {
                            new bootstrap.Modal(document.getElementById('modalAddStage')).show();
                        }, 400);
                    };
                    addBtn.classList.remove('d-none');
                }
            });
        }

        // ✏ Modifier Stagiaire
        if (e.target.closest('.btn-edit-stagiaire')) {
            const id      = e.target.closest('.btn-edit-stagiaire').dataset.id;
            const content = document.getElementById('modal-edit-stagiaire-content');
            content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
            new bootstrap.Modal(document.getElementById('modalEditStagiaire')).show();

            fetch(`/stagiaires/${id}/edit-modal`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.text())
            .then(html => { content.innerHTML = html; });
        }

        // 🔄 Changer Statut
        if (e.target.closest('.status-select')) {
            const select = e.target.closest('.status-select');
            const stagiaireId = select.dataset.stagiaireId;
            const newStatus = select.value;

            // Sauvegarder l'ancienne valeur au cas où
            const oldValue = select.dataset.oldValue || select.value;
            select.dataset.oldValue = oldValue;

            // Désactiver temporairement le select
            select.disabled = true;

            fetch(`/stagiaires/${stagiaireId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ statut: newStatus })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    // Afficher un toast de succès
                    showToast('Statut mis à jour avec succès', 'success');
                    select.dataset.oldValue = newStatus;
                } else {
                    // Revenir à l'ancienne valeur
                    select.value = oldValue;
                    showToast('Erreur lors de la mise à jour', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                select.value = oldValue;
                showToast('Erreur réseau', 'error');
            })
            .finally(() => {
                select.disabled = false;
            });
        }

    });

    searchInput.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(doSearch, 350); });
    niveauFilter.addEventListener('change', () => {
        clearTimeout(timer);
        doSearch();
        // Mettre à jour l'apparence du filtre niveau
        if (niveauFilter.value) {
            niveauFilter.classList.add('filter-active');
        } else {
            niveauFilter.classList.remove('filter-active');
        }
    });
    statutFilter.addEventListener('change', () => {
        clearTimeout(timer);
        doSearch();
        // Mettre à jour l'apparence du filtre statut
        if (statutFilter.value) {
            statutFilter.classList.add('filter-active');
        } else {
            statutFilter.classList.remove('filter-active');
        }
    });

    // Initialiser l'apparence des filtres au chargement de la page
    function initializeFilters() {
        if (niveauFilter.value) {
            niveauFilter.classList.add('filter-active');
        } else {
            niveauFilter.classList.remove('filter-active');
        }

        if (statutFilter.value) {
            statutFilter.classList.add('filter-active');
        } else {
            statutFilter.classList.remove('filter-active');
        }
    }

    // Initialiser les filtres au chargement
    initializeFilters();

    // Fonction pour afficher les toasts
    function showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toast-container') || createToastContainer();
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        toastContainer.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        setTimeout(() => toast.remove(), 5000);
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }
})();
</script>
@endsection