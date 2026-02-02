<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\Validation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Définir le mapping polymorphique pour les relations morphTo
        // Note: Validation est ajouté pour éviter les erreurs de sérialisation Livewire,
        // même si ce n'est pas utilisé comme élément polymorphique
        Relation::enforceMorphMap([
            'pilier' => Pilier::class,
            'objectif_strategique' => ObjectifStrategique::class,
            'objectif_specifique' => ObjectifSpecifique::class,
            'validation' => Validation::class,
        ]);
    }
}
