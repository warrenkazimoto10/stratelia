<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'poste',
        'email_progression_notifications',
        'email_validation_requests',
        'email_validation_results',
        'email_weekly_reporting_reminders',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_progression_notifications' => 'boolean',
            'email_validation_requests' => 'boolean',
            'email_validation_results' => 'boolean',
            'email_weekly_reporting_reminders' => 'boolean',
        ];
    }

    // Relations
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    // Relations pour les éléments dont l'utilisateur est owner
    public function piliers(): HasMany
    {
        return $this->hasMany(Pilier::class, 'owner_id');
    }

    public function objectifsStrategiques(): HasMany
    {
        return $this->hasMany(ObjectifStrategique::class, 'owner_id');
    }

    public function objectifsSpecifiques(): HasMany
    {
        return $this->hasMany(ObjectifSpecifique::class, 'owner_id');
    }

    public function reportings(): HasMany
    {
        return $this->hasMany(Reporting::class, 'user_id');
    }

    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class, 'user_id');
    }

    /**
     * Obtenir les entrées de temps pour une date donnée
     */
    public function getTimeEntriesForDate($date)
    {
        return $this->timeEntries()->where('date', $date)->get();
    }

    // Méthodes de vérification des rôles
    public function hasRole($roleName): bool
    {
        return $this->role && $this->role->nom === $roleName;
    }

    public function isAdminGeneral(): bool
    {
        return $this->hasRole('admin_general');
    }

    public function isOwnerOS(): bool
    {
        return $this->hasRole('owner') || $this->hasRole('owner_os');
    }

    public function isOwnerOSP(): bool
    {
        return $this->hasRole('owner') || $this->hasRole('owner_osp');
    }

    public function isOwnerPIL(): bool
    {
        return $this->hasRole('owner') || $this->hasRole('owner_pil');
    }

    public function isOwnerAction(): bool
    {
        return $this->hasRole('owner') || $this->hasRole('owner_action');
    }

    // Nouvelles méthodes pour le système simplifié
    public function isOwner(): bool
    {
        return $this->hasRole('owner');
    }

    public function isAdmin(): bool
    {
        return $this->isAdminGeneral();
    }


    // Méthodes de permissions
    public function canCreatePilier(): bool
    {
        return $this->isAdminGeneral();
    }

    public function canCreateObjectifStrategique(): bool
    {
        return $this->isAdminGeneral();
    }

    public function canCreateObjectifSpecifique(): bool
    {
        return $this->isAdminGeneral() || $this->isOwner() || $this->isOwnerOS();
    }


    public function canUpdatePilier(): bool
    {
        return $this->isAdminGeneral();
    }

    public function canUpdateObjectifStrategique(): bool
    {
        return $this->isAdminGeneral();
    }

    public function canUpdateObjectifSpecifique(): bool
    {
        return $this->isAdminGeneral() || $this->isOwner() || $this->isOwnerOSP() || $this->isOwnerOS();
    }

    public function canDeletePilier($pilier = null): bool
    {
        return $this->isAdminGeneral();
    }

    public function canEditPilier($pilier = null): bool
    {
        return $this->isAdminGeneral();
    }

    // Nouvelles méthodes de permissions pour les objectifs stratégiques
    public function canEditObjectifStrategique(ObjectifStrategique $objectifStrategique): bool
    {
        return $this->isAdminGeneral() || $this->id === $objectifStrategique->owner_id;
    }

    public function canDeleteObjectifStrategique(ObjectifStrategique $objectifStrategique): bool
    {
        return $this->isAdminGeneral() || $this->id === $objectifStrategique->owner_id;
    }

    // Nouvelles méthodes de permissions pour les objectifs spécifiques
    public function canEditObjectifSpecifique(ObjectifSpecifique $objectifSpecifique): bool
    {
        if ($this->isAdminGeneral()) {
            return true;
        }
        
        // Owner (ou Owner OS) peut modifier si l'OSP appartient à son OS
        if (($this->isOwner() || $this->isOwnerOS()) && $objectifSpecifique->objectifStrategique->owner_id === $this->id) {
            return true;
        }
        
        // Owner de l'OSP peut modifier son propre OSP
        if ($this->id === $objectifSpecifique->owner_id) {
            return true;
        }
        
        return false;
    }

    public function canDeleteObjectifSpecifique(ObjectifSpecifique $objectifSpecifique): bool
    {
        if ($this->isAdminGeneral()) {
            return true;
        }
        
        // Owner (ou Owner OS) peut supprimer si progression <= 0
        if (($this->isOwner() || $this->isOwnerOS()) && $objectifSpecifique->objectifStrategique->owner_id === $this->id) {
            return $objectifSpecifique->taux_avancement <= 0;
        }
        
        return false;
    }

    public function canUpdateProgressionOSP(ObjectifSpecifique $objectifSpecifique): bool
    {
        // Seul l'admin_general et le owner de l'OSP peuvent modifier la progression
        return $this->isAdminGeneral() || ($this->isOwner() && $this->id === $objectifSpecifique->owner_id);
    }

    /**
     * Accessor pour afficher le nom avec le poste
     * Format: "nom - poste" ou juste "nom" si poste est vide
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->poste 
            ? "{$this->name} - {$this->poste}" 
            : $this->name;
    }

    /**
     * Envoyer la notification de réinitialisation de mot de passe.
     * Utilise une notification personnalisée qui passe par la queue.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
