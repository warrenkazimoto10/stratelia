<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TimeEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'heure_debut',
        'heure_fin',
        'duree_heures',
        'description',
        'element_type',
        'element_id',
        'activity_kind',
        'is_recurring',
        'recurring_pattern',
        'recurring_end_date',
    ];

    protected $casts = [
        'date' => 'date',
        'duree_heures' => 'decimal:2',
        'recurring_pattern' => 'array',
        'recurring_end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation polymorphique avec l'élément (Pilier, OS, OSP)
     */
    public function element(): MorphTo
    {
        return $this->morphTo('element', 'element_type', 'element_id');
    }

    /**
     * Relation avec les entrées récurrentes générées
     */
    public function recurringTimeEntries(): HasMany
    {
        return $this->hasMany(RecurringTimeEntry::class);
    }

    /**
     * Scope : Par utilisateur
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope : Par date
     */
    public function scopeByDate($query, $date)
    {
        return $query->where('date', $date);
    }

    /**
     * Scope : Par plage de dates
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope : Par élément
     */
    public function scopeByElement($query, $elementType, $elementId)
    {
        return $query->where('element_type', $elementType)
            ->where('element_id', $elementId);
    }

    /**
     * Scope : Entrées récurrentes
     */
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Scope : Entrées non récurrentes
     */
    public function scopeNonRecurring($query)
    {
        return $query->where('is_recurring', false);
    }

    /**
     * Calculer la durée en heures
     */
    public function getDurationInHours(): float
    {
        if ($this->duree_heures !== null) {
            return (float) $this->duree_heures;
        }

        if ($this->heure_debut && $this->heure_fin) {
            $heureDebut = is_string($this->heure_debut) ? $this->heure_debut : $this->heure_debut->format('H:i:s');
            $heureFin = is_string($this->heure_fin) ? $this->heure_fin : $this->heure_fin->format('H:i:s');
            
            $start = Carbon::parse($this->date->format('Y-m-d') . ' ' . $heureDebut);
            $end = Carbon::parse($this->date->format('Y-m-d') . ' ' . $heureFin);
            return $start->diffInHours($end, true);
        }

        return 0;
    }

    /**
     * Vérifier si cette entrée chevauche avec d'autres entrées
     */
    public function hasOverlap($userId = null): bool
    {
        $userId = $userId ?? $this->user_id;
        $date = $this->date;
        
        $heureDebut = is_string($this->heure_debut) ? $this->heure_debut : ($this->heure_debut ? $this->heure_debut->format('H:i:s') : null);
        $heureFin = is_string($this->heure_fin) ? $this->heure_fin : ($this->heure_fin ? $this->heure_fin->format('H:i:s') : null);
        
        $startTime = $heureDebut ? Carbon::parse($date->format('Y-m-d') . ' ' . $heureDebut) : null;
        $endTime = $heureFin ? Carbon::parse($date->format('Y-m-d') . ' ' . $heureFin) : null;

        if (!$startTime || !$endTime) {
            return false;
        }

        $overlapping = static::where('user_id', $userId)
            ->where('date', $date)
            ->where('id', '!=', $this->id ?? 0)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    // L'entrée commence pendant une autre entrée
                    $q->where('heure_debut', '<=', $startTime->format('H:i:s'))
                      ->where('heure_fin', '>', $startTime->format('H:i:s'));
                })->orWhere(function ($q) use ($startTime, $endTime) {
                    // L'entrée se termine pendant une autre entrée
                    $q->where('heure_debut', '<', $endTime->format('H:i:s'))
                      ->where('heure_fin', '>=', $endTime->format('H:i:s'));
                })->orWhere(function ($q) use ($startTime, $endTime) {
                    // L'entrée englobe complètement une autre entrée
                    $q->where('heure_debut', '>=', $startTime->format('H:i:s'))
                      ->where('heure_fin', '<=', $endTime->format('H:i:s'));
                });
            })
            ->exists();

        return $overlapping;
    }

    /**
     * Obtenir les entrées qui chevauchent
     */
    public function getOverlappingEntries($userId = null): \Illuminate\Database\Eloquent\Collection
    {
        $userId = $userId ?? $this->user_id;
        $date = $this->date;
        
        $heureDebut = is_string($this->heure_debut) ? $this->heure_debut : ($this->heure_debut ? $this->heure_debut->format('H:i:s') : null);
        $heureFin = is_string($this->heure_fin) ? $this->heure_fin : ($this->heure_fin ? $this->heure_fin->format('H:i:s') : null);
        
        $startTime = $heureDebut ? Carbon::parse($date->format('Y-m-d') . ' ' . $heureDebut) : null;
        $endTime = $heureFin ? Carbon::parse($date->format('Y-m-d') . ' ' . $heureFin) : null;

        if (!$startTime || !$endTime) {
            return collect();
        }

        return static::where('user_id', $userId)
            ->where('date', $date)
            ->where('id', '!=', $this->id ?? 0)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    $q->where('heure_debut', '<=', $startTime->format('H:i:s'))
                      ->where('heure_fin', '>', $startTime->format('H:i:s'));
                })->orWhere(function ($q) use ($startTime, $endTime) {
                    $q->where('heure_debut', '<', $endTime->format('H:i:s'))
                      ->where('heure_fin', '>=', $endTime->format('H:i:s'));
                })->orWhere(function ($q) use ($startTime, $endTime) {
                    $q->where('heure_debut', '>=', $startTime->format('H:i:s'))
                      ->where('heure_fin', '<=', $endTime->format('H:i:s'));
                });
            })
            ->get();
    }

    /**
     * Vérifier si l'entrée peut être modifiée (limite de 7 jours)
     */
    public function canEdit(): bool
    {
        if (!$this->date) {
            return false;
        }
        
        try {
            $entryDate = $this->date instanceof Carbon ? $this->date : Carbon::parse($this->date);
            $daysDiff = Carbon::now()->diffInDays($entryDate, false);
            return $daysDiff >= -6 && $daysDiff <= 0; // Aujourd'hui + 6 jours précédents
        } catch (\Exception $e) {
            Log::warning('Erreur dans canEdit()', [
                'timeEntry_id' => $this->id,
                'date' => $this->date,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Vérifier si l'entrée peut être supprimée
     */
    public function canDelete(): bool
    {
        return $this->canEdit(); // Même règle que l'édition
    }

    /**
     * Accessor : Format de l'heure de début
     */
    public function getHeureDebutFormattedAttribute(): string
    {
        if (!$this->heure_debut) {
            return '';
        }
        // Si c'est déjà une string (format H:i:s), extraire juste H:i
        if (is_string($this->heure_debut)) {
            return substr($this->heure_debut, 0, 5);
        }
        // Si c'est un objet Carbon/DateTime
        return Carbon::parse($this->heure_debut)->format('H:i');
    }

    /**
     * Accessor : Format de l'heure de fin
     */
    public function getHeureFinFormattedAttribute(): string
    {
        if (!$this->heure_fin) {
            return '';
        }
        // Si c'est déjà une string (format H:i:s), extraire juste H:i
        if (is_string($this->heure_fin)) {
            return substr($this->heure_fin, 0, 5);
        }
        // Si c'est un objet Carbon/DateTime
        try {
            return Carbon::parse($this->heure_fin)->format('H:i');
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * Accessor : Plage horaire formatée
     */
    public function getTimeRangeAttribute(): string
    {
        if ($this->heure_debut && $this->heure_fin) {
            return $this->heure_debut_formatted . ' - ' . $this->heure_fin_formatted;
        }
        if ($this->duree_heures) {
            $hours = floor($this->duree_heures);
            $minutes = ($this->duree_heures - $hours) * 60;
            return $hours . 'h' . ($minutes > 0 ? ' ' . $minutes . 'min' : '');
        }
        return '';
    }
}
