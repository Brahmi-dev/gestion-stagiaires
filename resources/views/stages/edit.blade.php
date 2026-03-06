{{-- resources/views/stages/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Modifier Stage')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Modifier le stage</h1>
    </div>
    <a href="{{ route('stages.show', $stage) }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:680px">
    <form method="POST" action="{{ route('stages.update', $stage) }}">
        @csrf @method('PUT')
        @include('stages._form')
        <div class="form-footer">
            <a href="{{ route('stages.show', $stage) }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </div>
    </form>
</div>
@endsection
