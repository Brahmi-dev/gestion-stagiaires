<?php
// ============================================================
// CONTROLLER : StageController
// app/Http/Controllers/StageController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Stagiaire;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class StageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Stage::with('stagiaire');

        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('service', 'like', "%{$search}%")
                  ->orWhereHas('stagiaire', function ($sq) use ($search) {
                      $sq->where('nom',    'like', "%{$search}%")
                         ->orWhere('prenom','like', "%{$search}%")
                         ->orWhere('cin',   'like', "%{$search}%");
                  });
            });
        }

        $stages = $query->orderBy('date_debut', 'desc')->paginate(15)->withQueryString();

        return view('stages.index', [
            'stages'  => $stages,
            'statuts' => Stage::$statuts,
            'search'  => $request->get('search', ''),
            'statut'  => $request->get('statut', ''),
        ]);
    }

    public function create(): View
    {
        return view('stages.create', [
            'stagiaires' => Stagiaire::orderBy('nom')->get(),
            'statuts'    => Stage::$statuts,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'stagiaire_id' => 'required|exists:stagiaires,id',
            'date_debut'   => 'required|date',
            'date_fin'     => 'required|date|after:date_debut',
            'service'      => 'required|string|max:150',
            'departement'  => 'nullable|string|max:150',
            'encadrant'    => 'nullable|string|max:150',
            'statut'       => 'required|in:en_attente,en_cours,termine,annule',
            'observations' => 'nullable|string',
        ]);

        // duree_semaines calculé automatiquement par le Model (booted)
        Stage::create($data);

        return redirect()
            ->route('stages.index')
            ->with('success', 'Stage ajouté avec succès.');
    }

    public function show(Stage $stage): View
    {
        return view('stages.show', ['stage' => $stage->load('stagiaire')]);
    }

    public function edit(Stage $stage): View
    {
        return view('stages.edit', [
            'stage'      => $stage,
            'stagiaires' => Stagiaire::orderBy('nom')->get(),
            'statuts'    => Stage::$statuts,
        ]);
    }

    public function update(Request $request, Stage $stage): RedirectResponse
    {
        $data = $request->validate([
            'stagiaire_id' => 'required|exists:stagiaires,id',
            'date_debut'   => 'required|date',
            'date_fin'     => 'required|date|after:date_debut',
            'service'      => 'required|string|max:150',
            'departement'  => 'nullable|string|max:150',
            'encadrant'    => 'nullable|string|max:150',
            'statut'       => 'required|in:en_attente,en_cours,termine,annule',
            'observations' => 'nullable|string',
        ]);

        $stage->update($data);

        return redirect()
            ->route('stages.show', $stage)
            ->with('success', 'Stage modifié avec succès.');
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
        if ($stage->statut !== 'termine') {
            return redirect()
                ->back()
                ->with('error', 'Le stage doit être marqué "Terminé" pour générer l\'attestation.');
        }

        $stage->load('stagiaire');

        // Marquer la date de génération
        $stage->update(['date_attestation' => now()]);

        // Charger la vue Blade resources/views/pdf/attestation.blade.php
        // et la convertir en PDF A4
        $pdf = Pdf::loadView('pdf.attestation', ['stage' => $stage])
                  ->setPaper('a4', 'portrait');

        $filename = 'attestation_' . $stage->stagiaire->cin . '.pdf';

        // download() = télécharger directement dans le navigateur
        return $pdf->download($filename);
    }
}
