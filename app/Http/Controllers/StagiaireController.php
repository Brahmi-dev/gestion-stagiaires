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
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StagiaireController extends Controller
{
    /**
     * Liste tous les stagiaires avec pagination et recherche
     */
    public function index(Request $request): View
    {
        // On commence une requête sur la table stagiaires
        $query = Stagiaire::withCount('stages'); // ajoute stages_count

        // Si l'utilisateur a tapé dans la barre de recherche
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom',          'like', "%{$search}%")
                  ->orWhere('prenom',     'like', "%{$search}%")
                  ->orWhere('cin',        'like', "%{$search}%")
                  ->orWhere('etablissement', 'like', "%{$search}%");
            });
        }

        // Filtre par niveau si sélectionné
        if ($niveau = $request->get('niveau')) {
            $query->where('niveau', $niveau);
        }

        // paginate(15) = 15 résultats par page, Laravel gère la pagination automatiquement
        $stagiaires = $query->orderBy('nom')->paginate(15)->withQueryString();

        return view('stagiaires.index', [
            'stagiaires' => $stagiaires,
            'niveaux'    => Stagiaire::$niveaux,
            'search'     => $request->get('search', ''),
            'niveau'     => $request->get('niveau', ''),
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
            'nom'           => 'required|string|max:100',
            'prenom'        => 'required|string|max:100',
            'cin'           => 'required|string|max:20|unique:stagiaires,cin',
            'email'         => 'nullable|email|max:150',
            'telephone'     => 'nullable|string|max:20',
            'specialite'    => 'required|string|max:150',
            'etablissement' => 'required|string|max:200',
            'annee_etude'   => 'required|string|max:50',
            'niveau'        => 'required|in:technicien_specialise,licence,master,doctorat',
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
            'niveaux'   => Stagiaire::$niveaux,
        ]);
    }

    /**
     * Sauvegarde la modification
     */
    public function update(Request $request, Stagiaire $stagiaire): RedirectResponse
    {
        $data = $request->validate([
            'nom'           => 'required|string|max:100',
            'prenom'        => 'required|string|max:100',
            // ignore_unique pour l'enregistrement en cours d'édition
            'cin'           => "required|string|max:20|unique:stagiaires,cin,{$stagiaire->id}",
            'email'         => 'nullable|email|max:150',
            'telephone'     => 'nullable|string|max:20',
            'specialite'    => 'required|string|max:150',
            'etablissement' => 'required|string|max:200',
            'annee_etude'   => 'required|string|max:50',
            'niveau'        => 'required|in:technicien_specialise,licence,master,doctorat',
        ]);

        $stagiaire->update($data);

        return redirect()
            ->route('stagiaires.show', $stagiaire)
            ->with('success', 'Stagiaire modifié avec succès.');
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
}
