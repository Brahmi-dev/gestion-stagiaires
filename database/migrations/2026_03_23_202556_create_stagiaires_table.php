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
        Schema::create('stagiaires', function (Blueprint $table) {
            $table->id();
            $table->string('prenom', 15);
            $table->string('nom', 15);
            $table->string('cin', 15)->unique();
            $table->string('email', 50)->nullable();
            $table->string('telephone', 20)->nullable();
            $table->string('specialite', 50)->nullable();
            $table->string('etablissement', 100)->nullable();
            $table->enum('ville', ['oujda', 'rabat', 'casablanca', 'fez'])->default('oujda');
            $table->string('annee_etude', 20)->nullable();
            $table->enum('niveau', ['technicien_specialisé', 'licence', 'master', 'ingénieur', 'doctorat'])->default('licence');
            $table->enum('statut', ['en_attente', 'accepte', 'refuse'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stagiaires');
        Schema::table('stagiaires', function (Blueprint $table) {
        $table->dropColumn('ville');
    });
    }
};
