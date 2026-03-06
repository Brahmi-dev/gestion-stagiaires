{{-- resources/views/stagiaires/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier Stagiaire')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier — {{ $stagiaire->prenom }} {{ $stagiaire->nom }}</h1>
    </div>
    <a href="{{ route('stagiaires.show', $stagiaire) }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:680px">
    <form method="POST" action="{{ route('stagiaires.update', $stagiaire) }}">
        @csrf @method('PUT')
        @include('stagiaires._form')
        <div class="form-footer">
            <a href="{{ route('stagiaires.show', $stagiaire) }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </div>
    </form>
</div>
@endsection
