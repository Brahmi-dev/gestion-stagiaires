<?php
// ============================================================
// MIGRATION : table stages
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            // Clé étrangère : chaque stage appartient à un stagiaire
            // onDelete('cascade') = si on supprime le stagiaire, ses stages sont supprimés aussi
            $table->foreignId('stagiaire_id')
                  ->constrained('stagiaires')
                  ->onDelete('cascade');
            $table->date('date_debut');                          // Date de début du stage
            $table->date('date_fin');                            // Date de fin
            $table->unsignedInteger('duree_semaines');           // Calculé automatiquement
            $table->string('service', 150);                      // ex: Service Informatique
            $table->string('departement', 150)->nullable();      // ex: DSI
            $table->string('encadrant', 150)->nullable();        // Nom encadrant
            $table->enum('statut', [
                'en_attente',
                'en_cours',
                'termine',
                'annule'
            ])->default('en_attente');
            $table->text('observations')->nullable();
            $table->timestamp('date_attestation')->nullable();   // Rempli quand PDF généré
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
