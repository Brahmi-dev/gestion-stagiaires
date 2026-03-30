<form method="POST" action="{{ route('stages.update', $stage) }}">
    @csrf @method('PUT')
    <div class="row g-3 p-2">

        {{-- Stagiaire (lecture seule) --}}
        <div class="col-12">
            <label class="form-label fw-semibold">Stagiaire</label>
            <div class="form-control bg-light">
                {{ $stage->stagiaire->prenom }} {{ $stage->stagiaire->nom }}
                <span class="text-muted ms-2">{{ $stage->stagiaire->cin }}</span>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Date de début</label>
            <input type="date" name="date_debut" class="form-control"
                   value="{{ $stage->date_debut->format('Y-m-d') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Date de fin</label>
            <input type="date" name="date_fin" class="form-control"
                   value="{{ $stage->date_fin->format('Y-m-d') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Service</label>
            <input type="text" name="service" class="form-control"
                   value="{{ $stage->service }}" required maxlength="150">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Département</label>
            <input type="text" name="departement" class="form-control"
                   value="{{ $stage->departement }}" maxlength="150">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Encadrant</label>
            <input type="text" name="encadrant" class="form-control"
                   value="{{ $stage->encadrant }}" maxlength="30">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Observations</label>
            <textarea name="observations" class="form-control" rows="3">{{ $stage->observations }}</textarea>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top mt-2">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i> Enregistrer
            </button>
        </div>
    </div>
</form>