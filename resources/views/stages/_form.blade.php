 
<div class="form-grid form-grid-1" style="padding:20px">

    {{-- Stagiaire --}}
    <div class="field" style="position:relative">
        <label class="field-label">Stagiaire</label>
        <input type="hidden" name="stagiaire_id" id="stagiaire-id"
               value="{{ old('stagiaire_id', $stage->stagiaire_id ?? request('stagiaire_id')) }}">
        @php
            $s = isset($stage) && $stage->stagiaire
                ? $stage->stagiaire
                : \App\Models\Stagiaire::find(request('stagiaire_id'));
        @endphp
        @if($s)
            <div class="field-input" style="background:#F8FAFC;cursor:default;display:flex;align-items:center;gap:12px">
                <span style="font-weight:600;color:#1B3A6B">{{ $s->prenom }} {{ $s->nom }}</span>
                <span style="color:#94A3B8;font-size:13px">{{ $s->cin }}</span>
                <span style="color:#94A3B8;font-size:13px">— {{ $s->etablissement }}</span>
            </div>
        @else
            <div class="field-input" style="background:#FEF2F2;color:#DC2626">
                ⚠ Stagiaire introuvable
            </div>
        @endif
        @error('stagiaire_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    {{-- Dates --}}
    <div class="form-grid form-grid-2">
        <div class="field">
            <label class="field-label">Date de début </label>
            <input type="date" name="date_debut" class="field-input {{ $errors->has('date_debut') ? 'error' : '' }}"
                   value="{{ old('date_debut', isset($stage) ? $stage->date_debut->format('Y-m-d') : '') }}" required>
            @error('date_debut') <span class="field-error">⚠ {{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label class="field-label">Date de fin </label>
            <input type="date" name="date_fin" class="field-input {{ $errors->has('date_fin') ? 'error' : '' }}"
                   value="{{ old('date_fin', isset($stage) ? $stage->date_fin->format('Y-m-d') : '') }}" required>
            @error('date_fin') <span class="field-error">⚠ {{ $message }}</span> @enderror
        </div>
    </div>

    {{-- Service --}}
    <div class="field">
        <label class="field-label">Service </label>
        <input type="text" name="service" class="field-input {{ $errors->has('service') ? 'error' : '' }}"
               value="{{ old('service', $stage->service ?? '') }}"
               placeholder="Service Informatique" required>
        @error('service') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    {{-- Département & Encadrant --}}
    <div class="form-grid form-grid-2">
        <div class="field">
            <label class="field-label">Département</label>
            <input type="text" name="departement" class="field-input"
                   value="{{ old('departement', $stage->departement ?? '') }}" placeholder="DSI">
        </div>
        <div class="field">
            <label class="field-label">Encadrant</label>
            <input type="text" name="encadrant" maxlength="30" class="field-input"
                   value="{{ old('encadrant', $stage->encadrant ?? '') }}" placeholder="M. / Mme.">
        </div>
    </div>

    {{-- Observations --}}
    <div class="field">
        <label class="field-label">Observations</label>
        <textarea name="observations" class="field-input" rows="3"
                  placeholder="Remarques éventuelles...">{{ old('observations', $stage->observations ?? '') }}</textarea>
    </div>

</div>