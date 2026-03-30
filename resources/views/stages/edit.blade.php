 
@extends('layouts.app')
@section('title', 'Modifier Stage')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier le Stage</h1>
        <p class="page-sub">{{ $stage->stagiaire->prenom }} {{ $stage->stagiaire->nom }}</p>
    </div>
    <a href="{{ route('stages.show', $stage) }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('stages.update', $stage) }}">
        @csrf @method('PUT')
        @include('stages._form', ['stage' => $stage])
        <div style="padding:20px;border-top:1px solid #e2e8f0">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </div>
    </form>
</div>
@endsection