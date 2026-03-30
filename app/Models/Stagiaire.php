<?php

// ============================================================
// MODEL : Stagiaire
// app/Models/Stagiaire.php
//
// Le Model représente une ligne dans la table stagiaires.
// Il définit :
//   - $fillable : les colonnes qu'on peut remplir en masse
//   - Les relations avec d'autres tables
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stagiaire extends Model
{
    // Colonnes autorisées pour create() et update()
    protected $fillable = [
        'nom',
        'prenom',
        'cin',
        'email',
        'telephone',
        'specialite',
        'etablissement',
        'ville',
        'annee_etude',
        'niveau',
        'statut',
    ];

    // Labels lisibles pour l'affichage dans les vues
    public static $niveaux = [
        'technicien_specialise' => 'Technicien Spécialisé',
        'licence' => 'Licence',
        'master' => 'Master',
        'ingenieur' => 'Ingénieur',
        'doctorat' => 'Doctorat',
    ];

    // Labels et couleurs des statuts (comme pour les stages)
    public static array $statuts = [
        'en_attente' => ['label' => '⏳ En attente', 'class' => 'bg-warning text-dark'],
        'accepte' => ['label' => '✅ Accepté', 'class' => 'bg-success'],
        'refuse' => ['label' => '❌ Refusé', 'class' => 'bg-danger'],
    ];

    // Relation : un stagiaire peut avoir plusieurs stages
    // Utilisation : $stagiaire->stages
    public function stages(): HasMany
    {
        return $this->hasMany(Stage::class);
    }

    // Accessor : retourne "Prénom NOM" d'un seul coup
    // Utilisation : $stagiaire->nom_complet
    public function getNomCompletAttribute(): string
    {
        return $this->prenom.' '.$this->nom;
    }

    // Accessor : label lisible du niveau
    public function getNiveauLabelAttribute()
{
    return match($this->niveau) {
        'technicien_specialise' => 'technicien Spécialisé',
        'licence' => 'Licence',
        'master' => 'Master',
        'doctorat' => 'Doctorat',
        default => $this->niveau,
    };
}

    // Accessor : label lisible du statut
    public function getStatutLabelAttribute(): string
    {
        return self::$statuts[$this->statut]['label'] ?? $this->statut;
    }

    // Accessor : classe CSS du statut
    public function getStatutClassAttribute(): string
    {
        return self::$statuts[$this->statut]['class'] ?? 'bg-secondary';
    }
}
