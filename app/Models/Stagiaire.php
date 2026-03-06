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
        'annee_etude',
        'niveau',
    ];

    // Labels lisibles pour l'affichage dans les vues
    public static array $niveaux = [
        'technicien_specialise' => 'Technicien Spécialisé',
        'licence'               => 'Licence',
        'master'                => 'Master',
        'doctorat'              => 'Doctorat',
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
        return $this->prenom . ' ' . $this->nom;
    }

    // Accessor : label lisible du niveau
    public function getNiveauLabelAttribute(): string
    {
        return self::$niveaux[$this->niveau] ?? $this->niveau;
    }
}
