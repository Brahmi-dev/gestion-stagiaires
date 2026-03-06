{{-- resources/views/stages/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Stages')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Stages</h1>
        <p class="page-sub">{{ $stages->total() }} stage(s) enregistré(s)</p>
    </div>
    <a href="{{ route('stages.create') }}" class="btn btn-primary">+ Nouveau stage</a>
</div>

{{-- Filtres --}}
<div class="card" style="margin-bottom:16px">
    <form method="GET" action="{{ route('stages.index') }}" class="filter-form">
        <input type="text" name="search" class="field-input" placeholder="Nom, CIN, service..."
               value="{{ $search }}" style="flex:1">
        <select name="statut" class="field-input" style="width:180px">
            <option value="">Tous les statuts</option>
            @foreach($statuts as $val => $info)
                <option value="{{ $val }}" {{ $statut === $val ? 'selected' : '' }}>{{ $info['label'] }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
        @if($search || $statut)
            <a href="{{ route('stages.index') }}" class="btn btn-ghost">Réinitialiser</a>
        @endif
    </form>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Stagiaire</th>
                <th>Service</th>
                <th>Période</th>
                <th>Durée</th>
                <th>Statut</th>
                <th>Attestation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stages as $stage)
            @php $st = \App\Models\Stage::$statuts[$stage->statut] @endphp
            <tr>
                <td>
                    <strong>{{ $stage->stagiaire->prenom }} {{ $stage->stagiaire->nom }}</strong><br>
                    <small>{{ $stage->stagiaire->cin }}</small>
                </td>
                <td>
                    {{ $stage->service }}<br>
                    @if($stage->encadrant)
                        <small style="color:#64748b">{{ $stage->encadrant }}</small>
                    @endif
                </td>
                <td style="font-size:12px;font-family:monospace">
                    {{ $stage->date_debut->format('d/m/Y') }}<br>
                    {{ $stage->date_fin->format('d/m/Y') }}
                </td>
                <td style="text-align:center;font-weight:700">{{ $stage->duree_semaines }}w</td>
                <td><span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span></td>
                <td>
                    @if($stage->date_attestation)
                        <span style="color:#1a7a4a;font-size:11px">
                            ✓ {{ $stage->date_attestation->format('d/m/Y') }}
                        </span>
                    @else
                        <span style="color:#94a3b8">—</span>
                    @endif
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('stages.show', $stage) }}" class="btn btn-sm btn-ghost">👁</a>
                        <a href="{{ route('stages.edit', $stage) }}" class="btn btn-sm btn-ghost">✏</a>
                        @if($stage->statut === 'termine')
                        <a href="{{ route('stages.attestation', $stage) }}" class="btn btn-sm btn-gold" target="_blank">📄</a>
                        @endif
                        <form method="POST" action="{{ route('stages.destroy', $stage) }}"
                              onsubmit="return confirm('Supprimer ce stage ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="empty">Aucun stage trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination-wrap">{{ $stages->links() }}</div>
</div>
@endsection
