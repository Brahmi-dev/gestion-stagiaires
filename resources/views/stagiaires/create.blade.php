{{-- resources/views/stagiaires/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Nouveau Stagiaire')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nouveau Stagiaire</h1>
        <p class="page-sub">Remplissez les informations ci-dessous</p>
    </div>
    <a href="{{ route('stagiaires.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:680px">
    <form method="POST" action="{{ route('stagiaires.store') }}">
        @csrf
        @include('stagiaires._form')
        <div class="form-footer">
            <a href="{{ route('stagiaires.index') }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </div>
    </form>
</div>
@endsection
