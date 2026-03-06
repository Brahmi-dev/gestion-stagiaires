{{-- resources/views/stagiaires/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Stagiaires')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Stagiaires</h1>
        <p class="page-sub">{{ $stagiaires->total() }} stagiaire(s) enregistré(s)</p>
    </div>
    <a href="{{ route('stagiaires.create') }}" class="btn btn-primary">+ Nouveau stagiaire</a>
</div>

{{-- Formulaire de recherche --}}
<div class="card" style="margin-bottom:16px">
    <form method="GET" action="{{ route('stagiaires.index') }}" class="filter-form">
        <input type="text" name="search" class="field-input" placeholder="Rechercher nom, CIN, établissement..."
               value="{{ $search }}" style="flex:1">
        <select name="niveau" class="field-input" style="width:200px">
            <option value="">Tous les niveaux</option>
            @foreach($niveaux as $val => $label)
                <option value="{{ $val }}" {{ $niveau === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
        @if($search || $niveau)
            <a href="{{ route('stagiaires.index') }}" class="btn btn-ghost">Réinitialiser</a>
        @endif
    </form>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Stagiaire</th>
                <th>CIN</th>
                <th>Établissement</th>
                <th>Spécialité</th>
                <th>Niveau</th>
                <th>Stages</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stagiaires as $s)
            <tr>
                <td>
                    <strong>{{ $s->prenom }} {{ $s->nom }}</strong><br>
                    <small style="color:#64748b">{{ $s->email }}</small>
                </td>
                <td style="font-family:monospace;font-weight:700">{{ $s->cin }}</td>
                <td>{{ $s->etablissement }}</td>
                <td>{{ $s->specialite }}</td>
                <td><span class="badge badge-info">{{ $s->niveau_label }}</span></td>
                <td style="text-align:center">
                    <span class="badge badge-warning">{{ $s->stages_count }}</span>
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('stagiaires.show', $s) }}"  class="btn btn-sm btn-ghost">👁</a>
                        <a href="{{ route('stagiaires.edit', $s) }}"  class="btn btn-sm btn-ghost">✏</a>
                        <form method="POST" action="{{ route('stagiaires.destroy', $s) }}"
                              onsubmit="return confirm('Supprimer ce stagiaire et tous ses stages ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty">Aucun stagiaire trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination automatique --}}
    <div class="pagination-wrap">
        {{ $stagiaires->links() }}
    </div>
</div>
@endsection
