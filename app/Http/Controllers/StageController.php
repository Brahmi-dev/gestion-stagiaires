<?php

// ============================================================
// CONTROLLER : StageController
// app/Http/Controllers/StageController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Stagiaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StageController extends Controller
{
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $query = Stage::with('stagiaire');

        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('service', 'like', "%{$search}%")
                    ->orWhereHas('stagiaire', function ($sq) use ($search) {
                        $sq->where('nom', 'like', "%{$search}%")
                            ->orWhere('prenom', 'like', "%{$search}%")
                            ->orWhere('cin', 'like', "%{$search}%");
                    });
            });
        }

        $limit = $request->get('limit', 10);
        $stages = $query->orderBy('date_debut', 'desc')->paginate($limit)->withQueryString();

        // Auto-update statut
        $today = \Carbon\Carbon::today();
        foreach ($stages as $stage) {
            if ($today->lt($stage->date_debut) && $stage->statut !== 'en_attente') {
                $stage->update(['statut' => 'en_attente']);
            } elseif ($today->between($stage->date_debut, $stage->date_fin) && $stage->statut !== 'en_cours') {
                $stage->update(['statut' => 'en_cours']);
            } elseif ($today->gt($stage->date_fin) && $stage->statut !== 'terminé') {
                $stage->update(['statut' => 'terminé']);
            }
        }

        $stages = $query->orderBy('date_debut', 'desc')->paginate($limit)->withQueryString();

        if ($request->ajax() || $request->has('ajax')) {
            $html = view('stages._table', compact('stages'))->render();

            return response()->json([
                'html' => $html,
                'total' => $stages->total(),
            ]);
        }

        return view('stages.index', [
            'stages' => $stages,
            'statuts' => Stage::$statuts,
            'search' => $request->get('search', ''),
            'statut' => $request->get('statut', ''),
        ]);
    }

    public function create(): View
    {
        $stagiaires = Stagiaire::orderBy('nom')->get();
        $statuts = Stage::$statuts;
        $stage = null;

        return view('stages.create', compact('stagiaires', 'statuts', 'stage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'stagiaire_id' => 'required|exists:stagiaires,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'service' => 'required|string|max:150',
            'departement' => 'nullable|string|max:150',
            'encadrant' => 'nullable|string|max:150',
            'observations' => 'nullable|string',
        ]);

        $data['statut'] = 'en_attente'; // toujours en_attente à la création
        // duree_semaines calculé automatiquement par le Model (booted)
        Stage::create($data);

        return redirect()
            ->route('stages.index')
            ->with('success', 'Stage ajouté avec succès.');
    }

    public function show(Stage $stage): View
    {
        $stage->load('stagiaire');
        $estTermine = \Carbon\Carbon::today()->gte($stage->date_fin);

        // Auto-update statut si date_fin passée
        if ($estTermine && $stage->statut === 'en_cours') {
            $stage->update(['statut' => 'terminé']);
        }

        return view('stages.show', compact('stage', 'estTermine'));
    }

    public function edit(Stage $stage): View
    {
        return view('stages.edit', [
            'stage' => $stage,
            'stagiaires' => Stagiaire::orderBy('nom')->get(),
            'statuts' => Stage::$statuts,
        ]);
    }

    public function update(Request $request, Stage $stage)
    {
        $request->validate([
            'service' => 'required',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        $stage->update($request->only([
            'service', 'encadrant', 'date_debut', 'date_fin', 'description',
        ]));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'stage' => $stage]);
        }

        return back()->with('success', 'Stage modifié.');
    }

    public function destroy(Stage $stage): RedirectResponse
    {
        $stage->delete();

        return redirect()
            ->route('stages.index')
            ->with('success', 'Stage supprimé.');
    }

    // ============================================================
    // GÉNÉRATION PDF — c'est ici que l'attestation est créée
    // Route : GET /stages/{stage}/attestation
    // ============================================================
    public function attestation(Stage $stage)
    {
        $estTermine = \Carbon\Carbon::today()->gte($stage->date_fin);

        if (! $estTermine && $stage->statut !== 'terminé') {
            return redirect()->back()
                ->with('error', 'Le stage n\'est pas encore terminé.');
        }

        // Auto-update statut
        if ($estTermine && $stage->statut !== 'terminé') {
            $stage->update(['statut' => 'terminé']);
        }

        $stage->load('stagiaire');
        $stage->update(['date_attestation' => now()]);

        $pdf = Pdf::loadView('pdf.attestation', ['stage' => $stage])
            ->setPaper('a4', 'portrait');

        return $pdf->download('attestation_'.$stage->stagiaire->cin.'.pdf');
    }

    // Modal Show
    public function modal(Stage $stage)
    {
        $stage->load('stagiaire');
        $st = Stage::$statuts[$stage->statut];

        $rows = [
            'Stagiaire' => $stage->stagiaire->prenom.' '.$stage->stagiaire->nom.' ('.$stage->stagiaire->cin.')',
            'Service' => $stage->service,
            'Département' => $stage->departement ?? '—',
            'Encadrant' => $stage->encadrant ?? '—',
            'Date début' => $stage->date_debut->format('d/m/Y'),
            'Date fin' => $stage->date_fin->format('d/m/Y'),
            'Durée' => $stage->duree_semaines.' semaine(s)',
            'Statut' => $stage->statut_label,
            'Observations' => $stage->observations ?? '—',
        ];

        $html = '<div class="row g-0">';
        foreach ($rows as $label => $value) {
            $html .= '<div class="col-12 d-flex border-bottom py-2 px-1">
            <span class="text-muted fw-semibold" style="inline-size:140px;min-inline-size:140px;font-size:13px">'.e($label).'</span>
            <span style="font-size:14px">'.e($value).'</span>
        </div>';
        }
        $html .= '</div>';

        return response()->json([
            'html' => $html,
            'attestation_url' => $stage->statut === 'terminé'
                ? route('stages.attestation', $stage)
                : null,
        ]);
    }

    // Modal Edit
    public function editModal(Stage $stage)
    {
        $stage->load('stagiaire');
        $statuts = Stage::$statuts;

        return view('stages._form_modal', compact('stage', 'statuts'));
    }
}
