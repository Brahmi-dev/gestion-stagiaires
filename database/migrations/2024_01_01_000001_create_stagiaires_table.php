<?php
// ============================================================
// MIGRATION : table stagiaires
// Commande pour créer : php artisan make:migration create_stagiaires_table
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stagiaires', function (Blueprint $table) {
            $table->id();                                    // id BIGINT AUTO_INCREMENT PK
            $table->string('nom', 100);                      // Nom de famille
            $table->string('prenom', 100);                   // Prénom
            $table->string('cin', 20)->unique();             // CIN unique (ex: F747474)
            $table->string('email', 150)->nullable();        // Email optionnel
            $table->string('telephone', 20)->nullable();     // Téléphone optionnel
            $table->string('specialite', 150);               // ex: Développement Digital
            $table->string('etablissement', 200);            // ex: ISTA Offshoring Oujda
            $table->string('annee_etude', 50);               // ex: 2ème année
            $table->enum('niveau', [
                'technicien_specialise',
                'licence',
                'master',
                'diplomé',
                'doctorat'
            ])->default('technicien_specialise');
            $table->timestamps();                            // created_at + updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stagiaires');
    }
};
