<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stagiaire_id')->constrained('stagiaires')->onDelete('cascade');
            $table->string('service', 100);
            $table->string('departement', 100)->nullable();
            $table->string('encadrant', 100)->nullable();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->integer('duree_semaines')->nullable();
            $table->text('description')->nullable();
            $table->text('observations')->nullable();
            $table->enum('statut', ['en_attente', 'en_cours', 'terminé', 'annulé'])->default('en_attente');
            $table->date('date_attestation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
