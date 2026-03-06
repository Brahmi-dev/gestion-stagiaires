

<div class="form-grid form-grid-1" style="padding:20px">

    
    <div class="field">
        <label class="field-label">Stagiaire </label>
        <select name="stagiaire_id" class="field-input {{ $errors->has('stagiaire_id') ? 'error' : '' }}" required>
            <option value="">— Choisir un stagiaire —</option>
            @foreach($stagiaires as $s)
                <option value="{{ $s->id }}"
                    {{ old('stagiaire_id', $stage->stagiaire_id ?? request('stagiaire_id')) == $s->id ? 'selected' : '' }}>
                    {{ $s->prenom }} {{ $s->nom }} — {{ $s->cin }}
                </option>
            @endforeach
        </select>
        @error('stagiaire_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

   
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

    
    <div class="field">
        <label class="field-label">Service </label>
        <input type="text" name="service" class="field-input {{ $errors->has('service') ? 'error' : '' }}"
               value="{{ old('service', $stage->service ?? '') }}"
               placeholder="Service Informatique" required>
        @error('service') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    <div class="form-grid form-grid-2">
        <div class="field">
            <label class="field-label">Département</label>
            <input type="text" name="departement" class="field-input"
                   value="{{ old('departement', $stage->departement ?? '') }}" placeholder=" DSI">
        </div>
        <div class="field">
            <label class="field-label">Encadrant</label>
            <input type="text" name="encadrant" maxlength="30" class="field-input"
                   value="{{ old('encadrant', $stage->encadrant ?? '') }}" placeholder="M. / Mme.">
        </div>
    </div>


    <div class="field">
        <label class="field-label">Statut </label>
        <select name="statut" class="field-input" required>
            @foreach($statuts as $val => $info)
                <option value="{{ $val }}"
                    {{ old('statut', $stage->statut ?? 'en_attente') === $val ? 'selected' : '' }}>
                    {{ $info['label'] }}
                </option>
            @endforeach
        </select>
    </div>

   
    <div class="field">
        <label class="field-label">Observations</label>
        <textarea name="observations" class="field-input" rows="3"
                  placeholder="Remarques éventuelles...">{{ old('observations', $stage->observations ?? '') }}</textarea>
    </div>

</div>
