<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Reporting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'element_type',
        'element_id',
        'semaine_start',
        'semaine_end',
        'annee',
        'numero_semaine',
        'activites_realisees',
        'difficultes',
        'commentaires',
        'selected_log_ids',
        'statut',
        'soumis_at',
    ];

    protected $casts = [
        'semaine_start' => 'date',
        'semaine_end' => 'date',
        'soumis_at' => 'datetime',
        'selected_log_ids' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les pièces jointes
     */
    public function attachments()
    {
        return $this->hasMany(ReportingAttachment::class);
    }

    /**
     * Relation polymorphique avec l'élément (Pilier, OS, OSP)
     */
    public function element()
    {
        return $this->morphTo('element', 'element_type', 'element_id');
    }
    
    /**
     * Accessor pour obtenir l'élément de manière sécurisée
     */
    public function getElementSafe()
    {
        if (!$this->element_type || !$this->element_id) {
            return null;
        }
        
        $morphMap = \Illuminate\Database\Eloquent\Relations\Relation::morphMap();
        
        // Vérifier si le type est dans le morph map
        if (!isset($morphMap[$this->element_type])) {
            // Si c'est un nom de classe complet, essayer de le convertir
            if (strpos($this->element_type, 'App\\Models\\') === 0) {
                $className = $this->element_type;
                $shortName = strtolower(str_replace(['App\\Models\\', '_'], ['', $className]));
                // Chercher dans le morph map
                foreach ($morphMap as $key => $class) {
                    if ($class === $className) {
                        return $class::find($this->element_id);
                    }
                }
            }
            return null;
        }
        
        try {
            return $this->element;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Scope : Par utilisateur
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope : Par semaine
     */
    public function scopeBySemaine($query, $semaineStart, $annee = null)
    {
        $query->where('semaine_start', $semaineStart);
        if ($annee) {
            $query->where('annee', $annee);
        }
        return $query;
    }

    /**
     * Scope : Soumis
     */
    public function scopeSoumis($query)
    {
        return $query->where('statut', 'soumis');
    }

    /**
     * Scope : Brouillon
     */
    public function scopeBrouillon($query)
    {
        return $query->where('statut', 'brouillon');
    }

    /**
     * Accessor : Label de la semaine
     */
    public function getSemaineLabelAttribute()
    {
        $start = Carbon::parse($this->semaine_start)->format('d/m/Y');
        $end = Carbon::parse($this->semaine_end)->format('d/m/Y');
        return "Semaine {$this->numero_semaine} ({$start} - {$end})";
    }

    /**
     * Accessor : Badge du statut
     */
    public function getStatutBadgeAttribute()
    {
        return match($this->statut) {
            'soumis' => '<span class="badge bg-success">Soumis</span>',
            'brouillon' => '<span class="badge bg-secondary">Brouillon</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->statut) . '</span>',
        };
    }

    /**
     * Méthode : Soumettre le reporting
     */
    public function submit()
    {
        $this->update([
            'statut' => 'soumis',
            'soumis_at' => now(),
        ]);
    }

    /**
     * Méthode : Vérifier si le reporting est en retard
     */
    public function isLate()
    {
        $now = Carbon::now();
        $deadline = Carbon::parse($this->semaine_end)->endOfDay();
        return $now->isAfter($deadline) && $this->statut === 'brouillon';
    }

    /**
     * Méthode : Obtenir le nom de l'élément
     */
    public function getElementName()
    {
        if (!$this->element_type || !$this->element_id) {
            return 'Global';
        }

        try {
            $element = $this->element;
            return $element ? ($element->libelle ?? $element->code ?? 'N/A') : 'N/A';
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    /**
     * Méthode : Obtenir le code de l'élément
     */
    public function getElementCode()
    {
        if (!$this->element_type || !$this->element_id) {
            return null;
        }

        try {
            $element = $this->element;
            return $element ? ($element->code ?? null) : null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
