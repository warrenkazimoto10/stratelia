<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ObjectifSpecifique extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'libelle',
        'description',
        'objectif_strategique_id',
        'owner_id',
        'taux_avancement',
        'date_echeance',
        'date_realisation',
        'statut_validation',
        'taux_avancement_avant_validation',
        'date_validation_100',
        'valide_par'
    ];

    protected $casts = [
        'taux_avancement' => 'decimal:2',
        'taux_avancement_avant_validation' => 'decimal:2',
        'date_echeance' => 'date',
        'date_realisation' => 'date',
        'date_validation_100' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function objectifStrategique()
    {
        return $this->belongsTo(ObjectifStrategique::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Relation avec le validateur (celui qui a validé le passage à 100%)
     */
    public function validePar()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }


    /**
     * Relation avec les commentaires
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Relation avec les commentaires triés par date (plus récent en premier)
     */
    public function commentsLatest()
    {
        return $this->morphMany(Comment::class, 'commentable')->latest();
    }

    /**
     * Scope pour filtrer par propriétaire
     */
    public function scopeByOwner($query, ?int $ownerId)
    {
        if ($ownerId !== null) {
            return $query->where('owner_id', $ownerId);
        }
        return $query;
    }

    /**
     * Scope pour filtrer par progression (taux d'avancement)
     */
    public function scopeByProgress($query, ?float $min = null, ?float $max = null)
    {
        if ($min !== null) {
            $query->where('taux_avancement', '>=', $min);
        }
        if ($max !== null) {
            $query->where('taux_avancement', '<=', $max);
        }
        return $query;
    }

    /**
     * Scope pour filtrer par date d'échéance
     */
    public function scopeByDateRange($query, ?string $startDate = null, ?string $endDate = null)
    {
        if ($startDate !== null) {
            $query->where('date_echeance', '>=', $startDate);
        }
        if ($endDate !== null) {
            $query->where('date_echeance', '<=', $endDate);
        }
        return $query;
    }

    /**
     * Scope pour filtrer par objectif stratégique
     */
    public function scopeByObjectifStrategique($query, ?int $objectifStrategiqueId)
    {
        if ($objectifStrategiqueId !== null) {
            return $query->where('objectif_strategique_id', $objectifStrategiqueId);
        }
        return $query;
    }

    /**
     * Scope pour filtrer les objectifs spécifiques actifs
     */
    public function scopeActive($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Scope pour filtrer les objectifs en retard (date d'échéance passée et non complétés)
     */
    public function scopeOverdue($query)
    {
        return $query->where('date_echeance', '<', now())
            ->where('taux_avancement', '<', 100);
    }

    /**
     * Retourne le taux d'avancement stocké directement dans la base de données
     */
    public function getTauxAvancementAttribute()
    {
        return $this->attributes['taux_avancement'] ?? 0;
    }

    /**
     * Méthode pour obtenir le taux d'avancement calculé sans récursion
     */
    public function getCalculatedTauxAvancement()
    {
        return $this->getTauxAvancementAttribute();
    }

    /**
     * Obtient le code complet (Pilier.OS.OSPEC)
     */
    public function getCodeCompletAttribute()
    {
        if ($this->objectifStrategique && $this->objectifStrategique->pilier) {
            return $this->objectifStrategique->pilier->code . '.' . 
                   $this->objectifStrategique->code . '.' . 
                   $this->code;
        }
        return $this->code;
    }

    /**
     * Mettre à jour le taux d'avancement et propager vers l'objectif stratégique parent
     */
    public function updateTauxAvancement(): void
    {
        try {
            // Invalider le cache de la hiérarchie du pilier si nécessaire
            if ($this->objectifStrategique && $this->objectifStrategique->pilier) {
                Cache::forget("pilier_hierarchy_{$this->objectifStrategique->pilier->id}");
            }
            
            // Propager vers l'objectif stratégique parent pour recalculer sa progression
            if ($this->objectifStrategique) {
                $this->objectifStrategique->updateTauxAvancement();
            }
        } catch (\Exception $e) {
            Log::warning('⚠️ Erreur propagation OSP vers OS', [
                'error' => $e->getMessage(), 
                'osp_id' => $this->id
            ]);
        }
    }

    // Événements
    protected static function booted()
    {
        static::saved(function ($objectifSpecifique) {
            // Vérifier si le taux d'avancement a changé
            if ($objectifSpecifique->wasChanged('taux_avancement')) {
                $oldTaux = $objectifSpecifique->getOriginal('taux_avancement') ?? 0;
                $currentTaux = $objectifSpecifique->taux_avancement;
                
                // Propager vers l'objectif stratégique parent
                $objectifSpecifique->updateTauxAvancement();
                
                // Créer une notification de changement d'avancement
                if (abs($currentTaux - $oldTaux) > 0.01) { // Tolérance de 0.01%
                    app(\App\Services\NotificationService::class)->notifyAvancementChange(
                        'objectif_specifique',
                        $objectifSpecifique->id,
                        $oldTaux,
                        $currentTaux,
                        $objectifSpecifique
                    );
                }
            }
        });
    }

    /**
     * Obtient la couleur hiérarchisée basée sur le pilier via l'OS
     */
    public function getHierarchicalColor($level = 2)
    {
        return $this->objectifStrategique ? $this->objectifStrategique->getHierarchicalColor($level) : '#007bff';
    }

    /**
     * Obtient la couleur de texte appropriée
     */
    public function getTextColor($backgroundColor = null)
    {
        return $this->objectifStrategique ? $this->objectifStrategique->getTextColor($backgroundColor ?? $this->getHierarchicalColor(2)) : 'white';
    }


    /**
     * Scope pour les OSP en attente de validation
     */
    public function scopePendingValidation($query)
    {
        return $query->where('statut_validation', 'en_attente');
    }

    /**
     * Vérifier si une validation est nécessaire pour passer à 100%
     */
    public function needsValidation(): bool
    {
        return $this->getValidator() !== null;
    }

    /**
     * Détermine le validateur approprié selon la hiérarchie des owners
     * 
     * Retourne null si pas de validation nécessaire
     * Retourne le User validateur sinon
     */
    public function getValidator(): ?User
    {
        $ospOwner = $this->owner;
        $osOwner = $this->objectifStrategique?->owner;
        $pilierOwner = $this->objectifStrategique?->pilier?->owner;
        
        // Cas 1 : Tous les owners sont identiques → Pas de validation nécessaire
        if ($ospOwner && $osOwner && $pilierOwner 
            && $ospOwner->id === $osOwner->id 
            && $osOwner->id === $pilierOwner->id) {
            return null;
        }
        
        // Cas 2 : Owner OSP = Owner OS ≠ Owner Pilier → Le pilier owner valide
        if ($ospOwner && $osOwner && $pilierOwner
            && $ospOwner->id === $osOwner->id 
            && $osOwner->id !== $pilierOwner->id) {
            return $pilierOwner;
        }
        
        // Cas 3 : Owner OSP ≠ Owner OS → L'OS owner valide
        if ($ospOwner && $osOwner && $ospOwner->id !== $osOwner->id) {
            return $osOwner;
        }
        
        // Cas 4 : Fallback sur Admin Général si un owner manque
        return User::whereHas('role', function($query) {
            $query->where('nom', 'admin_general');
        })->first();
    }

    /**
     * Vérifie si l'OSP est verrouillé (validé à 100%)
     */
    public function isLocked(): bool
    {
        return $this->statut_validation === 'valide' && $this->taux_avancement >= 100;
    }

    /**
     * Vérifie si un utilisateur peut diminuer la progression d'un OSP verrouillé
     */
    public function canDecreaseProgress(User $user): bool
    {
        // Si l'OSP n'est pas verrouillé, permettre la modification
        if (!$this->isLocked()) {
            return true;
        }

        // Si l'OSP est verrouillé, seuls l'admin général et le owner de l'OS parent peuvent diminuer
        if ($user->isAdminGeneral()) {
            return true;
        }

        // Vérifier si l'utilisateur est le owner de l'OS parent
        $osOwner = $this->objectifStrategique?->owner;
        if ($osOwner && $osOwner->id === $user->id) {
            return true;
        }

        // Le owner de l'OSP lui-même ne peut pas diminuer si verrouillé
        if ($this->owner_id === $user->id) {
            return false;
        }

        // Autres utilisateurs ne peuvent pas diminuer
        return false;
    }

}
