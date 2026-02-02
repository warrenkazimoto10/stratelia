<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'sous_action_id',
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'duree_estimee',
        'priorite',
        'statut',
        'taux_avancement',
        'owner_id',
        'notes',
        'tags',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'duree_estimee' => 'integer',
        'taux_avancement' => 'decimal:2',
        'tags' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec la sous-action
     * Note: Le modèle SousAction n'existe pas encore, cette relation est commentée
     */
    // public function sousAction(): BelongsTo
    // {
    //     return $this->belongsTo(SousAction::class);
    // }

    /**
     * Relation avec l'utilisateur propriétaire
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
