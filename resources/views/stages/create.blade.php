 
@extends('layouts.app')
@section('title', 'Nouveau Stage')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Nouveau Stage</h1>
        <p class="page-sub">Remplissez les informations ci-dessous</p>
    </div>
    <a href="{{ route('stages.index') }}" class="btn btn-ghost">← Retour</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('stages.store') }}">
        @csrf
        @include('stages._form', ['stage' => null])
        <div style="padding:20px;border-top:1px solid #e2e8f0">
            <button type="submit" class="btn btn-primary">Enregistrer le stage</button>
        </div>
    </form>
</div>
@endsection