{{-- resources/views/stagiaires/_form.blade.php
     Partagé entre create.blade.php et edit.blade.php
     old('champ', $stagiaire->champ ?? '') récupère :
       - La vieille valeur si validation a échoué (old)
       - La valeur existante si on édite ($stagiaire->champ)
       - '' si nouveau formulaire
--}}
<div class="form-grid form-grid-2">

    <div class="field">
        <label class="field-label">Prénom </label>
        <input type="text"  name="prenom" maxlength="15" class="field-input {{ $errors->has('prenom') ? 'error' : '' }}"
               value="{{ old('prenom', $stagiaire->prenom ?? '') }}" placeholder="Amine" required>
        @error('prenom') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label class="field-label">Nom </label>
        <input type="text" name="nom" maxlength="15" class="field-input {{ $errors->has('nom') ? 'error' : '' }}"
               value="{{ old('nom', $stagiaire->nom ?? '') }}" placeholder="SALHI" required>
        @error('nom') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label class="field-label">CIN </label>
        <input type="text" name="cin" maxlength="15" class="field-input {{ $errors->has('cin') ? 'error' : '' }}"
               value="{{ old('cin', $stagiaire->cin ?? '') }}" placeholder="F747474" required>
        @error('cin') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label class="field-label">Niveau </label>
        <select name="niveau" maxlength="25" class="field-input" required>
            @foreach($niveaux as $val => $label)
                <option value="{{ $val }}"
                    {{ old('niveau', $stagiaire->niveau ?? 'technicien_specialise') === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('niveau') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label class="field-label">Email</label>
        <input type="email" name="email" maxlength="50" class="field-input"
               value="{{ old('email', $stagiaire->email ?? '') }}" placeholder="email@example.com">
    </div>

    <div class="field">
        <label class="field-label">Téléphone</label>
        <input type="text" name="telephone" maxlength="20" class="field-input"
               value="{{ old('telephone', $stagiaire->telephone ?? '') }}" placeholder="06XXXXXXXX">
    </div>

    <div class="field col-span-2">
        <label class="field-label">Spécialité </label>
        <input type="text" name="specialite" maxlength="50" class="field-input {{ $errors->has('specialite') ? 'error' : '' }}"
               value="{{ old('specialite', $stagiaire->specialite ?? '') }}"
               placeholder="Développement Digital" required>
        @error('specialite') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    <div class="field col-span-2">
        <label class="field-label">Établissement </label>
        <input type="text" name="etablissement" maxlength="100" class="field-input {{ $errors->has('etablissement') ? 'error' : '' }}"
               value="{{ old('etablissement', $stagiaire->etablissement ?? '') }}"
               placeholder="ISTA Offshoring Oujda" required>
        @error('etablissement') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

    <div class="field col-span-2">
        <label class="field-label">Année d'étude </label>
        <input type="text" name="annee_etude" maxlength="20" class="field-input {{ $errors->has('annee_etude') ? 'error' : '' }}"
               value="{{ old('annee_etude', $stagiaire->annee_etude ?? '') }}"
               placeholder="2ème année" required>
        @error('annee_etude') <span class="field-error">⚠ {{ $message }}</span> @enderror
    </div>

</div>
