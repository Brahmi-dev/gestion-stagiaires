<?php

// ============================================================
// SEEDER : données de test
// Commande : php artisan db:seed
// ============================================================

namespace Database\Seeders;

use App\Models\Stage;
use App\Models\Stagiaire;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte admin: create or update with hashed password
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@fso.ma'],
            [
                'name' => 'Administrateur FSO',
                'password' => Hash::make('Admin@2026'),
                'role' => 'admin',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // Stagiaire de test (celui de l'image)
        $s1 = Stagiaire::create([
            'nom' => 'SALHI',
            'prenom' => 'Amine',
            'cin' => 'F747474',
            'email' => 'amine.salhi@email.com',
            'telephone' => '0661234567',
            'specialite' => 'Développement Digital',
            'etablissement' => 'ISTA Offshoring Oujda',
            'annee_etude' => '2ème année',
            'niveau' => 'technicien_specialisé',
        ]);

        Stage::create([
            'stagiaire_id' => $s1->id,
            'date_debut' => '2024-04-01',
            'date_fin' => '2024-05-05',
            'duree_semaines' => 5,
            'service' => 'Service Informatique',
            'departement' => 'DSI',
            'encadrant' => 'M. Hassan Benali',
            'statut' => 'terminé',
            'date_attestation' => '2024-11-25 10:00:00',
        ]);
    }
}
