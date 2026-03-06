<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Stagiaire;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'totalStagiaires'  => Stagiaire::count(),
            'totalStages'      => Stage::count(),
            'stagesEnCours'    => Stage::where('statut', 'en_cours')->count(),
            'stagesTermines'   => Stage::where('statut', 'termine')->count(),
            'attestations'     => Stage::whereNotNull('date_attestation')->count(),
            'derniersStages'   => Stage::with('stagiaire')
                                       ->orderBy('created_at', 'desc')
                                       ->take(5)->get(),
        ]);
    }
}
