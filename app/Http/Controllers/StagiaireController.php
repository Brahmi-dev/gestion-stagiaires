<?php

// ============================================================
// CONTROLLER : StagiaireController
// app/Http/Controllers/StagiaireController.php
//
// Un controller gère les actions CRUD :
//   index   → afficher la liste
//   create  → afficher le formulaire de création
//   store   → enregistrer en base
//   show    → afficher un stagiaire
//   edit    → afficher le formulaire de modification
//   update  → sauvegarder la modification
//   destroy → supprimer
// ============================================================

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StagiaireController extends Controller
{
    /**
     * Liste tous les stagiaires avec pagination et recherche
     */
    public function index(Request $request)
    {
        $query = Stagiaire::with('stages');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                    ->orWhere('prenom', 'like', "%$search%")
                    ->orWhere('cin', 'like', "%$search%")
                    ->orWhere('etablissement', 'like', "%$search%")
                    ->orWhere('ville', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        if ($request->filled('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        $limit = $request->get('limit', 10);
        $stagiaires = $query->latest()->paginate($limit)->withQueryString();
        $niveaux = Stagiaire::distinct()->orderBy('niveau')->pluck('niveau')->filter();

        if ($request->ajax() || $request->has('ajax')) {
            $html = view('stagiaires._table', compact('stagiaires'))->render();

            return response()->json([
                'html' => $html,
                'total' => $stagiaires->total(),
                'has_more' => $stagiaires->hasMorePages(),
                'limit' => $limit,
            ]);
        }

        return view('stagiaires.index', [
            'stagiaires' => $stagiaires,
            'niveaux' => $niveaux,
            'statuts' => Stagiaire::$statuts,
        ]);
    }

    /**
     * Affiche le formulaire de création
     */
    public function create(): View
    {
        return view('stagiaires.create', [
            'niveaux' => Stagiaire::$niveaux,
        ]);
    }

    /**
     * Enregistre le nouveau stagiaire en base
     */
    public function store(Request $request): RedirectResponse
    {
        // validate() vérifie les données ET renvoie automatiquement
        // vers le formulaire avec les erreurs si ça ne passe pas
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'cin' => 'required|string|max:20|unique:stagiaires,cin',
            'email' => 'nullable|email|max:150',
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'required|string|max:150',
            'etablissement' => 'required|string|max:200',
            'ville' => 'required|string|max:150',
            'annee_etude' => 'required|string|max:50',
            'niveau' => 'required|in:technicien_specialisé,licence,master,ingénieur,doctorat',
            'statut' => 'required|in:en_attente,accepte,refuse',
        ]);

        Stagiaire::create($data);

        // redirect()->route() redirige vers une route nommée
        // with('success', ...) envoie un message flash (affiché une seule fois)
        return redirect()
            ->route('stagiaires.index')
            ->with('success', 'Stagiaire ajouté avec succès.');
    }

    /**
     * Affiche la fiche détaillée d'un stagiaire avec ses stages
     */
    public function show(Stagiaire $stagiaire): View
    {
        // load() charge la relation stages (lazy eager loading)
        $stagiaire->load('stages');

        return view('stagiaires.show', compact('stagiaire'));
    }

    /**
     * Affiche le formulaire de modification
     */
    public function edit(Stagiaire $stagiaire): View
    {
        return view('stagiaires.edit', [
            'stagiaire' => $stagiaire,
            'niveaux' => Stagiaire::$niveaux,
        ]);
    }

    /**
     * Sauvegarde la modification
     */
    public function update(Request $request, Stagiaire $stagiaire)
    {
        $request->validate([
            'prenom' => 'required|max:15',
            'nom' => 'required|max:15',
            'cin' => 'required|max:15',
            'niveau' => 'required',
            'statut' => 'required',
        ]);

        $stagiaire->update($request->only([
            'prenom', 'nom', 'cin', 'niveau', 'statut',
            'email', 'telephone', 'annee_etude', 'specialite', 'etablissement','ville'
        ]));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'stagiaire' => $stagiaire]);
        }

        return back()->with('success', 'Stagiaire modifié.');
    }

    /**
     * Supprime un stagiaire (et ses stages en cascade)
     */
    public function destroy(Stagiaire $stagiaire): RedirectResponse
    {
        $stagiaire->delete();

        return redirect()
            ->route('stagiaires.index')
            ->with('success', 'Stagiaire supprimé.');
    }

    // Modal Show
    public function modal(Stagiaire $stagiaire)
    {
        $stagiaire->load('stages');
        $statut_label = $stagiaire->statut === 'accepte' ? '✅ Accepté'
            : ($stagiaire->statut === 'refuse' ? '❌ Refusé' : '⏳ En attente');

        $rows = [
            'Prénom' => $stagiaire->prenom,
            'Nom' => $stagiaire->nom,
            'CIN' => $stagiaire->cin,
            'Email' => $stagiaire->email ?? '—',
            'Téléphone' => $stagiaire->telephone ?? '—',
            'Spécialité' => $stagiaire->specialite,
            'Établissement' => $stagiaire->etablissement,
            'Ville' => $stagiaire->ville ?? '—',
            'Année' => $stagiaire->annee_etude,
            'Niveau' => $stagiaire->niveau_label,
            'Statut' => $statut_label,
            'Stages' => $stagiaire->stages->count().' stage(s)',
        ];

        $html = '<div class="row g-0">';
        foreach ($rows as $label => $value) {
            $html .= '<div class="col-12 d-flex border-bottom py-2 px-3">
            <span class="text-muted fw-semibold" style="inline-size:140px;min-inline-size:140px;font-size:13px">'.e($label).'</span>
            <span style="font-size:14px">'.e($value).'</span>
        </div>';
        }
        $html .= '</div>';

        return response()->json([
            'html' => $html,
            'can_add_stage' => $stagiaire->statut === 'accepte',
        ]);
    }

    // Modal Edit
    public function editModal(Stagiaire $stagiaire)
    {
        return view('stagiaires._form_modal', compact('stagiaire'));
    }

    /**
     * Met à jour uniquement le statut d'un stagiaire
     */
    public function updateStatus(Request $request, Stagiaire $stagiaire)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,accepte,refuse',
        ]);

        $stagiaire->update(['statut' => $request->statut]);

        return response()->json([
            'success' => true,
            'statut' => $stagiaire->statut,
            'message' => 'Statut mis à jour avec succès.'
        ]);
    }
}
