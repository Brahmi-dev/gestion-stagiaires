<?php
// ============================================================
// MODEL : Stage
// app/Models/Stage.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Stage extends Model
{
    protected $fillable = [
        'stagiaire_id',
        'date_debut',
        'date_fin',
        'duree_semaines',
        'service',
        'departement',
        'encadrant',
        'statut',
        'observations',
        'date_attestation',
    ];

    // Cast automatique : les dates sont converties en objets Carbon
    // Ce qui permet : $stage->date_debut->format('d/m/Y')
    protected $casts = [
        'date_debut'       => 'date',
        'date_fin'         => 'date',
        'date_attestation' => 'datetime',
    ];

    // Labels et couleurs des statuts
    public static array $statuts = [
        'en_attente' => ['label' => 'En attente', 'class' => 'badge-warning'],
        'en_cours'   => ['label' => 'En cours',   'class' => 'badge-info'   ],
        'termine'    => ['label' => 'Terminé',     'class' => 'badge-success'],
        'annule'     => ['label' => 'Annulé',      'class' => 'badge-danger' ],
    ];

    // Durée en toutes lettres pour l'attestation
    public static array $dureeEnLettres = [
        1 => 'Une semaine',      2 => 'Deux semaines',
        3 => 'Trois semaines',   4 => 'Quatre semaines',
        5 => 'Cinq semaines',    6 => 'Six semaines',
        7 => 'Sept semaines',    8 => 'Huit semaines',
        9 => 'Neuf semaines',   10 => 'Dix semaines',
       11 => 'Onze semaines',   12 => 'Douze semaines',
    ];

    // Calcule automatiquement duree_semaines avant chaque sauvegarde
    protected static function booted(): void
    {
        static::saving(function (Stage $stage) {
            if ($stage->date_debut && $stage->date_fin) {
                $debut = Carbon::parse($stage->date_debut);
                $fin   = Carbon::parse($stage->date_fin);
                $stage->duree_semaines = (int) ceil($debut->diffInDays($fin) / 7);
            }
        });
    }

    // Relation : un stage appartient à UN stagiaire
    // Utilisation : $stage->stagiaire->nom
    public function stagiaire(): BelongsTo
    {
        return $this->belongsTo(Stagiaire::class);
    }

    // Accessor : label lisible du statut
    public function getStatutLabelAttribute(): string
    {
        return self::$statuts[$this->statut]['label'] ?? $this->statut;
    }

    // Accessor : durée en lettres pour l'attestation PDF
    public function getDureeLettresAttribute(): string
    {
        return self::$dureeEnLettres[$this->duree_semaines]
            ?? $this->duree_semaines . ' semaines';
    }
}
