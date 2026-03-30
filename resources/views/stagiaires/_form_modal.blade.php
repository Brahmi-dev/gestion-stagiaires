<form method="POST" action="{{ route('stagiaires.update', $stagiaire) }}">
    @csrf @method('PUT')
    <div class="row g-3 p-4">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Prénom</label>
            <input type="text" name="prenom" class="form-control"
                   value="{{ $stagiaire->prenom }}" required maxlength="15">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Nom</label>
            <input type="text" name="nom" class="form-control"
                   value="{{ $stagiaire->nom }}" required maxlength="15">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">CIN</label>
            <input type="text" name="cin" class="form-control"
                   value="{{ $stagiaire->cin }}" required maxlength="15">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Niveau</label>
            <select name="niveau" class="form-select" required>
                @foreach(['technicien_specialise'=>'Technicien Spécialisé','licence'=>'Licence','master'=>'Master','ingenieur'=>'Ingénieur','doctorat'=>'Doctorat'] as $val=>$lab)
                    <option value="{{ $val }}" {{ $stagiaire->niveau==$val?'selected':'' }}>{{ $lab }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Statut</label>
            <select name="statut" class="form-select">
                <option value="en_attente" {{ $stagiaire->statut=='en_attente'?'selected':'' }}>⏳ En attente</option>
                <option value="accepte"    {{ $stagiaire->statut=='accepte'?'selected':'' }}>✅ Accepté</option>
                <option value="refuse"     {{ $stagiaire->statut=='refuse'?'selected':'' }}>❌ Refusé</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ $stagiaire->email }}" maxlength="50">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Téléphone</label>
            <input type="text" name="telephone" class="form-control"
                   value="{{ $stagiaire->telephone }}" maxlength="20">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Année d'étude</label>
            <input type="text" name="annee_etude" class="form-control"
                   value="{{ $stagiaire->annee_etude }}" required maxlength="20">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Spécialité</label>
            <input type="text" name="specialite" class="form-control"
                   value="{{ $stagiaire->specialite }}" required maxlength="50">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Établissement</label>
            <input type="text" name="etablissement" class="form-control"
                   value="{{ $stagiaire->etablissement }}" required maxlength="100">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Ville</label>
            <input type="text" name="ville" class="form-control"
                   value="{{ $stagiaire->ville }}" required maxlength="50">
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i> Enregistrer
            </button>
        </div>
    </div>
</form>