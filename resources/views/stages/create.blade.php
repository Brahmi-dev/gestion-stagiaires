
@extends('layouts.app')
@section('title', 'Nouveau Stage')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nouveau Stage</h1>
    </div>
    <a href="{{ route('stages.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card" style="max-width:680px">
    <form method="POST" action="{{ route('stages.store') }}">
        @csrf
        @include('stages._form')
        <div class="form-footer">
            <a href="{{ route('stages.index') }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </div>
    </form>
</div>
@endsection
