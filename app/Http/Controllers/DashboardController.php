<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Stagiaire;
use Illuminate\View\View;

class DashboardController extends Controller
{
   public function index(): View
    {
        $hasStatut = \Schema::hasColumn('stages', 'statut');

        return view('dashboard', [
            'totalStagiaires' => Stagiaire::count(),
            'totalStages'     => Stage::count(),
            'stagesEnCours'   => $hasStatut ? Stage::where('statut', 'en_cours')->count()  : 0,
            'stagesTermines'  => $hasStatut ? Stage::where('statut', 'termine')->count()   : 0,
            'stagesAnnules'   => $hasStatut ? Stage::where('statut', 'annule')->count()    : 0,
            'attestations'    => $hasStatut ? Stage::where('statut', 'termine')->count()   : 0,
            'derniersStages'  => Stage::with('stagiaire')->orderBy('created_at', 'desc')->take(5)->get(),

            // Graphe par mois
            'stagesParMois' => Stage::selectRaw("DATE_FORMAT(date_debut, '%Y-%m') as mois_key, DATE_FORMAT(date_debut, '%b %Y') as mois, COUNT(*) as total")
                        ->groupByRaw("DATE_FORMAT(date_debut, '%Y-%m'), DATE_FORMAT(date_debut, '%b %Y')")
                        ->orderByRaw("DATE_FORMAT(date_debut, '%Y-%m')")
                        ->get(),
        ]);
    }
}
