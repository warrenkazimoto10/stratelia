<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dashboard\PersonalDashboardController;
use App\Http\Controllers\PilierController;
use App\Http\Controllers\ObjectifStrategiqueController;
use App\Http\Controllers\ObjectifSpecifiqueController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;

// Route d'accueil - Redirige vers le Dashboard Personnel
Route::get('/', function () {
    return redirect()->route('dashboard.personal');
});

// Routes d'authentification (Laravel Breeze ou UI)
// Rate limiting: 5 tentatives par minute par IP pour login
Route::middleware(['throttle:5,1'])->group(function () {
    Auth::routes();
});

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/personal', [PersonalDashboardController::class, 'index'])->name('dashboard.personal');
Route::get('/dashboard/admin', [\App\Http\Controllers\Dashboard\AdminDashboardController::class, 'index'])
    ->name('dashboard.admin');
    Route::get('/reporting', [DashboardController::class, 'reporting'])->name('reporting');
    Route::get('/reporting/advanced', [DashboardController::class, 'reporting'])->name('reporting.advanced');
    
    // Routes pour les reportings hebdomadaires
    // Rate limiting: 10 requêtes par minute pour exports PDF
    Route::get('/reportings/{reporting}/pdf', [\App\Http\Controllers\ReportingController::class, 'downloadPDF'])
        ->middleware('throttle:10,1')
        ->name('reportings.pdf');
    
    Route::get('/reportings/stats', [\App\Http\Controllers\ReportingController::class, 'stats'])->name('reportings.stats');
    Route::get('/reportings/stats/page', [\App\Http\Controllers\ReportingController::class, 'statsPage'])->name('reportings.stats.page');
    Route::post('/reportings/send-reminder', [\App\Http\Controllers\ReportingController::class, 'sendReminder'])->name('reportings.send-reminder');
    // Rate limiting: 30 requêtes par minute pour création/modification
    Route::resource('reportings', \App\Http\Controllers\ReportingController::class)
        ->middleware('throttle:30,1');
    Route::delete('/reportings/attachments/{attachment}', [\App\Http\Controllers\ReportingController::class, 'destroyAttachment'])
        ->middleware('throttle:30,1')
        ->name('reportings.attachments.destroy');
    
    // Routes pour la feuille de temps
    // IMPORTANT: Les routes spécifiques doivent être définies AVANT la route resource
    Route::get('/time-entries/calendar', [\App\Http\Controllers\TimeEntryController::class, 'calendar'])
        ->name('time-entries.calendar');
    Route::get('/time-entries/export/pdf', [\App\Http\Controllers\TimeEntryController::class, 'exportPdf'])
        ->middleware('throttle:10,1')
        ->name('time-entries.export.pdf');
    Route::get('/time-entries/export/excel', [\App\Http\Controllers\TimeEntryController::class, 'exportExcel'])
        ->middleware('throttle:10,1')
        ->name('time-entries.export.excel');
    Route::get('/api/time-entries/calendar-data', [\App\Http\Controllers\TimeEntryController::class, 'getCalendarData'])
        ->name('api.time-entries.calendar-data');
    Route::post('/api/time-entries/check-overlap', [\App\Http\Controllers\TimeEntryController::class, 'checkOverlap'])
        ->name('api.time-entries.check-overlap');
    Route::get('/api/time-entries/totals', [\App\Http\Controllers\TimeEntryController::class, 'totals'])
        ->name('api.time-entries.totals');
    Route::patch('/api/time-entries/{timeEntry}/move', [\App\Http\Controllers\TimeEntryController::class, 'move'])
        ->name('api.time-entries.move');
    Route::patch('/api/time-entries/{timeEntry}/resize', [\App\Http\Controllers\TimeEntryController::class, 'resize'])
        ->name('api.time-entries.resize');
    Route::post('/api/time-entries/{timeEntry}/duplicate', [\App\Http\Controllers\TimeEntryController::class, 'duplicate'])
        ->name('api.time-entries.duplicate');
    Route::get('/time-entries/stats', [\App\Http\Controllers\TimeEntryStatsController::class, 'index'])
        ->name('time-entries.stats');
    Route::get('/api/time-entries/stats/data', [\App\Http\Controllers\TimeEntryStatsController::class, 'api'])
        ->name('api.time-entries.stats.data');
    // Route resource (doit être après les routes spécifiques)
    Route::resource('time-entries', \App\Http\Controllers\TimeEntryController::class)
        ->middleware('throttle:30,1');
    
    // Routes pour les piliers (Admin général uniquement)
    // Rate limiting: 30 requêtes par minute pour création/modification
    Route::resource('piliers', PilierController::class)
        ->middleware('throttle:30,1');
    Route::get('/piliers/{pilier}/details', [PilierController::class, 'show'])->name('piliers.show');
    
    // Routes pour les objectifs stratégiques
    // Rate limiting: 30 requêtes par minute pour création/modification
    Route::resource('objectifs-strategiques', ObjectifStrategiqueController::class)
        ->middleware('throttle:30,1')
        ->parameters([
            'objectifs-strategiques' => 'objectif_strategique'
        ]);
    // Route POST dédiée pour la suppression via AJAX (évite les problèmes avec DELETE sur certains environnements)
    Route::post('objectifs-strategiques/{objectif_strategique}/supprimer', [ObjectifStrategiqueController::class, 'destroy'])
        ->name('objectifs-strategiques.supprimer')
        ->middleware('throttle:30,1');
    
    // Routes pour les objectifs spécifiques
    // Rate limiting: 30 requêtes par minute pour création/modification
    Route::resource('objectifs-specifiques', ObjectifSpecifiqueController::class)
        ->middleware('throttle:30,1')
        ->parameters([
            'objectifs-specifiques' => 'objectif_specifique'
        ]);
    
    // Route spéciale pour mettre à jour le taux d'avancement des objectifs spécifiques (AJAX)
    Route::patch('/objectifs-specifiques/{objectifSpecifique}/taux-avancement', [ObjectifSpecifiqueController::class, 'updateTauxAvancement'])
        ->name('objectifs-specifiques.update-taux-avancement');
    
    // Routes pour la validation de complétion à 100%
    Route::post('/objectifs-specifiques/{objectifSpecifique}/valider-completion', [ObjectifSpecifiqueController::class, 'validerCompletion'])
        ->name('objectifs-specifiques.valider-completion');
    Route::post('/objectifs-specifiques/{objectifSpecifique}/rejeter-completion', [ObjectifSpecifiqueController::class, 'rejeterCompletion'])
        ->name('objectifs-specifiques.rejeter-completion');
    
    // Route pour l'historique d'un objectif spécifique
    Route::get('/objectifs-specifiques/{objectifSpecifique}/history', [ObjectifSpecifiqueController::class, 'getHistory'])
        ->name('objectifs-specifiques.history');
    Route::get('/objectifs-specifiques/{objectifSpecifique}/historique', [ObjectifSpecifiqueController::class, 'historyPage'])
        ->name('objectifs-specifiques.history.page');
    
    // Routes pour les activités
    Route::get('/activities/create', [\App\Http\Controllers\ActivityController::class, 'create'])
        ->name('activities.create');
    Route::post('/activities', [\App\Http\Controllers\ActivityController::class, 'store'])
        ->name('activities.store');
    Route::get('/activities/{id}/edit', [\App\Http\Controllers\ActivityController::class, 'edit'])
        ->name('activities.edit');
    Route::post('/activities/{id}', [\App\Http\Controllers\ActivityController::class, 'update'])
        ->name('activities.update');
    Route::delete('/activities/{id}', [\App\Http\Controllers\ActivityController::class, 'destroy'])
        ->name('activities.destroy');
    
    // Routes pour la gestion des utilisateurs (Admin général uniquement)
    Route::resource('users', UserController::class);
    
    // Routes pour le profil utilisateur
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Routes d'administration (Admin général uniquement)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('user.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('user.store');
        Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('user.show');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('user.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('user.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('user.delete');
        Route::patch('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('user.toggle-status');
        
        // Routes admin pour la feuille de temps
        Route::get('/time-entries', [\App\Http\Controllers\Admin\TimeEntryAdminController::class, 'index'])->name('time-entries.index');
        Route::get('/time-entries/user/{user}', [\App\Http\Controllers\Admin\TimeEntryAdminController::class, 'byUser'])->name('time-entries.user');
        Route::get('/time-entries/stats', [\App\Http\Controllers\Admin\TimeEntryAdminController::class, 'stats'])->name('time-entries.stats');
        Route::get('/time-entries/dashboard', [\App\Http\Controllers\Admin\TimeEntryAdminController::class, 'dashboard'])->name('time-entries.dashboard');
        Route::get('/time-entries/batch-export', [\App\Http\Controllers\Admin\TimeEntryAdminController::class, 'batchExport'])->name('time-entries.batch-export');
        Route::post('/time-entries/batch-export', [\App\Http\Controllers\Admin\TimeEntryAdminController::class, 'processBatchExport'])->name('time-entries.batch-export.process');
    });
    
    // Routes pour les vues hiérarchiques
    Route::get('/hierarchie', function () {
        return view('hierarchie');
    })->name('hierarchie');
    
    Route::get('/tableau-avancement', function () {
        return view('tableau-avancement');
    })->name('tableau-avancement');
    
    // Route pour le téléchargement des fichiers Excel
    // Rate limiting: 10 requêtes par minute pour exports
    Route::get('/download-excel/{filename}', function ($filename) {
        $filepath = storage_path('app/exports/' . $filename);
        
        if (file_exists($filepath)) {
            return response()->download($filepath)->deleteFileAfterSend();
        }
        
        abort(404, 'Fichier non trouvé');
    })->middleware('throttle:10,1')->name('download.excel');
    
    // Route pour le téléchargement des fichiers PDF
    // Rate limiting: 10 requêtes par minute pour exports
    Route::get('/download-pdf/{filename}', function ($filename) {
        $filepath = storage_path('app/exports/' . $filename);
        
        if (file_exists($filepath)) {
            return response()->download($filepath)->deleteFileAfterSend();
        }
        
        abort(404, 'Fichier non trouvé');
    })->middleware('throttle:10,1')->name('download.pdf');
});

    // Route de déconnexion
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/');
    })->name('logout');
    
    // Route de test pour les notifications (à supprimer en production)
    Route::get('/test-notifications', function () {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        $user = Auth::user();
        $notifications = App\Models\Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('test-notifications', compact('notifications'));
    })->name('test-notifications');

    // Route de test pour les validations (à supprimer en production)
    Route::get('/test-validations', function () {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        $user = Auth::user();
        $validationService = app(\App\Services\ValidationService::class);
        $validations = $validationService->getPendingValidationsForUser($user);
        $stats = $validationService->getValidationStats();
        
        return view('test-validations', compact('validations', 'stats'));
    })->name('test-validations');

    // Route de test pour créer une validation (à supprimer en production)
    Route::get('/test-create-validation', function () {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        $user = Auth::user();
        $validationService = app(\App\Services\ValidationService::class);
        
        try {
            // Créer une validation de test
            $validation = $validationService->createValidationRequest(
                'pilier',
                1, // ID du premier pilier
                $user,
                [
                    'action' => 'change_owner',
                    'old_owner_id' => 1,
                    'new_owner_id' => 2,
                    'reason' => 'Test de validation - Changement de propriétaire'
                ]
            );
            
            return redirect()->back()->with('success', 'Validation de test créée avec succès ! ID: ' . $validation->id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la création de la validation : ' . $e->getMessage());
        }
    })->name('test-create-validation');
    
    // Route pour la vue générale
Route::get('/vue-generale', function () {
    return view('vue-generale');
})->name('vue-generale');

// API pour récupérer les données de la vue générale
Route::get('/api/vue-generale', function () {
    Log::info('🚀 [DEBUG] API vue générale appelée');
    
    try {
        $piliers = App\Models\Pilier::with([
            'owner',
            'objectifsStrategiques.owner',
            'objectifsStrategiques.objectifsSpecifiques.owner'
        ])->get();
        
        Log::info('📊 [DEBUG] Piliers récupérés:', ['count' => $piliers->count()]);
        
        // Calculer les taux d'avancement pour chaque niveau
        $piliers->each(function ($pilier) {
            // Calculer le taux du pilier comme moyenne des objectifs stratégiques
            $objectifsStrategiques = $pilier->objectifsStrategiques;
            $tauxAvancementPilier = 0;
            
            if ($objectifsStrategiques->count() > 0) {
                $objectifsStrategiques->each(function ($objectifStrategique) {
                    // Calculer le taux de l'objectif stratégique comme moyenne des objectifs spécifiques
                    $objectifsSpecifiques = $objectifStrategique->objectifsSpecifiques;
                    $tauxAvancementOS = 0;
                    
                    if ($objectifsSpecifiques->count() > 0) {
                        $objectifsSpecifiques->each(function ($objectifSpecifique) {
                            // Utiliser directement le taux_avancement stocké dans la base de données
                            if (!is_numeric($objectifSpecifique->taux_avancement)) {
                                $objectifSpecifique->taux_avancement = 0;
                            }
                        });
                        
                        $tauxAvancementOS = $objectifsSpecifiques->avg('taux_avancement');
                    }
                    
                    $objectifStrategique->taux_avancement = round($tauxAvancementOS, 2);
                });
                
                $tauxAvancementPilier = $objectifsStrategiques->avg('taux_avancement');
            }
            
            $pilier->taux_avancement = round($tauxAvancementPilier, 2);
        });
        
        Log::info('✅ [DEBUG] Calculs terminés, réponse préparée');
        
        return response()->json([
            'success' => true,
            'piliers' => $piliers
        ]);
    } catch (\Exception $e) {
        Log::error('💥 [DEBUG] Erreur dans l\'API vue générale:', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du chargement des données: ' . $e->getMessage()
        ], 500);
    }
});

// Route API pour mettre à jour le taux d'avancement d'un objectif spécifique
Route::put('/api/objectifs-specifiques/{objectifSpecifique}/taux-avancement', function (App\Models\ObjectifSpecifique $objectifSpecifique, Request $request) {
    Log::info('🔄 [DEBUG] Mise à jour objectif spécifique:', [
        'objectif_specifique_id' => $objectifSpecifique->id,
        'taux_avancement' => $request->taux_avancement
    ]);
    
    try {
        $oldTaux = $objectifSpecifique->taux_avancement;
        
        $objectifSpecifique->update([
            'taux_avancement' => $request->taux_avancement
        ]);
        
        // Recharger pour obtenir les taux calculés des parents
        $objectifSpecifique->refresh();
        $objectifStrategique = $objectifSpecifique->objectifStrategique;
        $pilier = $objectifStrategique ? $objectifStrategique->pilier : null;
        
        Log::info('✅ [DEBUG] Objectif spécifique mis à jour avec succès');
        
        return response()->json([
            'success' => true,
            'message' => 'Progression mise à jour avec succès',
            'updated_taux' => [
                'objectif_specifique' => $objectifSpecifique->taux_avancement,
                'objectif_strategique' => $objectifStrategique ? $objectifStrategique->taux_avancement : 0,
                'pilier' => $pilier ? $pilier->taux_avancement : 0,
            ]
        ]);
    } catch (\Exception $e) {
        Log::error('💥 [DEBUG] Erreur lors de la mise à jour:', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
        ], 500);
    }
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route API pour récupérer tous les piliers avec leurs taux d'avancement
Route::get('/api/piliers', function () {
    $piliers = App\Models\Pilier::with(['owner', 'objectifsStrategiques'])->get();
    
    // Calculer les taux d'avancement en temps réel pour chaque pilier
    $piliers->each(function ($pilier) {
        // Calculer la progression du pilier comme moyenne des objectifs stratégiques
        $objectifsStrategiques = $pilier->objectifsStrategiques;
        $tauxAvancementPilier = 0;
        
        if ($objectifsStrategiques->count() > 0) {
            // Calculer le taux d'avancement de chaque objectif stratégique
            $objectifsStrategiques->each(function ($objectif) {
                $objectif->taux_avancement = $objectif->getCalculatedTauxAvancement();
                if (!is_numeric($objectif->taux_avancement)) {
                    $objectif->taux_avancement = 0;
                }
            });
            
            // Calculer la moyenne des objectifs stratégiques
            $tauxAvancementPilier = $objectifsStrategiques->avg('taux_avancement');
        }
        
        $pilier->taux_avancement = round($tauxAvancementPilier, 2);
    });
    
    return response()->json($piliers);
});

// Routes API pour la navigation hiérarchique
Route::get('/api/piliers/{pilier}/objectifs-strategiques', function (App\Models\Pilier $pilier) {
    Log::info('🚀 [DEBUG] API appelée pour pilier:', ['pilier_id' => $pilier->id, 'pilier_code' => $pilier->code]);
    
    try {
        $objectifsStrategiques = $pilier->objectifsStrategiques()->with('owner')->get();
        \Log::info('📊 [DEBUG] Objectifs stratégiques trouvés:', ['count' => $objectifsStrategiques->count()]);
        
        // Calculer les taux d'avancement en temps réel pour chaque objectif stratégique
        $objectifsStrategiques->each(function ($objectif) {
            $objectif->taux_avancement = $objectif->getCalculatedTauxAvancement();
            // S'assurer que le taux est un nombre
            if (!is_numeric($objectif->taux_avancement)) {
                $objectif->taux_avancement = 0;
            }
            \Log::info('📈 [DEBUG] Taux calculé pour OS:', ['os_id' => $objectif->id, 'taux' => $objectif->taux_avancement]);
        });
        
        // Calculer la progression du pilier comme moyenne des objectifs stratégiques
        $tauxAvancementPilier = 0;
        if ($objectifsStrategiques->count() > 0) {
            $tauxAvancementPilier = $objectifsStrategiques->avg('taux_avancement');
        }
        
        $response = [
            'objectifs_strategiques' => $objectifsStrategiques,
            'pilier_code' => $pilier->code,
            'pilier_libelle' => $pilier->libelle,
            'description' => $pilier->description,
            'taux_avancement' => round($tauxAvancementPilier, 2),
            'nb_objectifs_strategiques' => $objectifsStrategiques->count(),
            'nb_objectifs_termines' => $objectifsStrategiques->where('taux_avancement', 100)->count()
        ];
        
        \Log::info('✅ [DEBUG] Réponse préparée:', $response);
        
        return response()->json($response);
    } catch (\Exception $e) {
        \Log::error('💥 [DEBUG] Erreur dans l\'API:', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
        
        return response()->json([
            'error' => 'Erreur lors du chargement des données: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('/api/objectifs-strategiques/{objectifStrategique}/objectifs-specifiques', function (App\Models\ObjectifStrategique $objectifStrategique) {
    Log::info('🚀 [DEBUG] API objectifs-specifiques appelée pour OS:', [
        'os_id' => $objectifStrategique->id,
        'os_code' => $objectifStrategique->code,
        'os_libelle' => $objectifStrategique->libelle
    ]);
    
    $objectifsSpecifiques = $objectifStrategique->objectifsSpecifiques()->with('owner')->get();
    $pilier = $objectifStrategique->pilier()->with('owner')->first();
    
    Log::info('📊 [DEBUG] Données récupérées:', [
        'objectifs_specifiques_count' => $objectifsSpecifiques->count(),
        'pilier_code' => $pilier ? $pilier->code : 'null'
    ]);
    
    // Calculer les taux d'avancement en temps réel pour chaque objectif spécifique
    $objectifsSpecifiques->each(function ($objectif) {
        $objectif->taux_avancement = $objectif->getCalculatedTauxAvancement();
        // S'assurer que le taux est un nombre
        if (!is_numeric($objectif->taux_avancement)) {
            $objectif->taux_avancement = 0;
        }
    });
    
    // Calculer la progression de l'objectif stratégique comme moyenne des objectifs spécifiques
    $tauxAvancementOS = 0;
    if ($objectifsSpecifiques->count() > 0) {
        $tauxAvancementOS = $objectifsSpecifiques->avg('taux_avancement');
    }
    
    $response = [
        'objectifs_specifiques' => $objectifsSpecifiques,
        'taux_avancement' => round($tauxAvancementOS, 2),
        'objectif_strategique_owner' => $objectifStrategique->owner ? $objectifStrategique->owner->name : null,
        'pilier_code' => $pilier->code,
        'pilier_libelle' => $pilier->libelle,
        'objectif_strategique_code' => $objectifStrategique->code,
        'objectif_strategique_libelle' => $objectifStrategique->libelle
    ];
    
    Log::info('✅ [DEBUG] Réponse préparée:', $response);
    
    return response()->json($response);
});


// Routes pour les suggestions de codes
Route::get('/api/objectifs-specifiques/codes/{objectifStrategiqueId}', function ($objectifStrategiqueId) {
    // Récupérer tous les codes d'objectifs spécifiques dans toute la base de données pour vérifier l'unicité globale
    $codes = App\Models\ObjectifSpecifique::pluck('code')->toArray();
    return response()->json(['codes' => $codes]);
});


// Routes pour les suggestions de codes d'objectifs stratégiques
Route::get('/api/objectifs-strategiques/codes/{pilierId}', function ($pilierId) {
    $codes = App\Models\ObjectifStrategique::where('pilier_id', $pilierId)
        ->pluck('code')
        ->toArray();
    return response()->json(['codes' => $codes]);
});

// Routes pour récupérer un objectif stratégique
Route::get('/api/objectifs-strategiques/{objectifStrategique}', function ($objectifStrategique) {
    $objectifStrategique = App\Models\ObjectifStrategique::with(['owner', 'pilier'])->findOrFail($objectifStrategique);
    return response()->json([
        'objectif_strategique' => $objectifStrategique
    ]);
});

// Routes pour récupérer un objectif spécifique
Route::get('/api/objectifs-specifiques/{objectifSpecifique}', function ($objectifSpecifique) {
    $objectifSpecifique = App\Models\ObjectifSpecifique::with(['owner', 'objectifStrategique'])->findOrFail($objectifSpecifique);
    return response()->json([
        'objectif_specifique' => $objectifSpecifique
    ]);
});

// Routes pour créer des objectifs stratégiques via API
Route::post('/api/objectifs-strategiques', function (Request $request) {
    Log::info('🚀 [DEBUG] API POST objectif stratégique appelée', [
        'request_all' => $request->all(),
        'request_json' => $request->json()->all(),
        'content_type' => $request->header('Content-Type')
    ]);
    
    $request->validate([
        'code' => 'required|string|max:10',
        'libelle' => 'required|string|max:255',
        'description' => 'nullable|string',
        'pilier_id' => 'required|exists:piliers,id',
        'owner_id' => 'nullable|exists:users,id',
    ]);

    try {
        $objectifStrategique = App\Models\ObjectifStrategique::create([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'description' => $request->description,
            'pilier_id' => $request->pilier_id,
            'owner_id' => $request->owner_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Objectif stratégique créé avec succès !',
            'objectif_strategique' => $objectifStrategique
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création : ' . $e->getMessage()
        ], 500);
    }
});

// Routes pour créer des objectifs spécifiques via API
Route::post('/api/objectifs-specifiques', function (Request $request) {
    $request->validate([
        'code' => 'required|string|max:10|unique:objectif_specifiques,code',
        'libelle' => 'required|string|max:255',
        'description' => 'nullable|string',
        'objectif_strategique_id' => 'required|exists:objectif_strategiques,id',
        'owner_id' => 'nullable|exists:users,id',
    ]);

    try {
        $objectifSpecifique = App\Models\ObjectifSpecifique::create([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'description' => $request->description,
            'objectif_strategique_id' => $request->objectif_strategique_id,
            'owner_id' => $request->owner_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Objectif spécifique créé avec succès !',
            'objectif_specifique' => $objectifSpecifique
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création : ' . $e->getMessage()
        ], 500);
    }
});

// Routes pour modifier des objectifs stratégiques via API
Route::put('/api/objectifs-strategiques/{objectifStrategique}', function (Request $request, $objectifStrategique) {
    Log::info('🚀 [DEBUG] API PUT objectif stratégique appelée', [
        'objectif_id' => $objectifStrategique,
        'request_all' => $request->all(),
        'request_json' => $request->json()->all(),
        'content_type' => $request->header('Content-Type')
    ]);
    
    $objectifStrategique = App\Models\ObjectifStrategique::findOrFail($objectifStrategique);
    
    $request->validate([
        'code' => 'required|string|max:10',
        'libelle' => 'required|string|max:255',
        'description' => 'nullable|string',
        'pilier_id' => 'required|exists:piliers,id',
        'owner_id' => 'nullable|exists:users,id',
    ]);

    try {
        $objectifStrategique->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'description' => $request->description,
            'pilier_id' => $request->pilier_id,
            'owner_id' => $request->owner_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Objectif stratégique modifié avec succès !',
            'objectif_strategique' => $objectifStrategique
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la modification : ' . $e->getMessage()
        ], 500);
    }
});

// Routes pour modifier des objectifs spécifiques via API
Route::put('/api/objectifs-specifiques/{objectifSpecifique}', function (Request $request, $objectifSpecifique) {
    $objectifSpecifique = App\Models\ObjectifSpecifique::findOrFail($objectifSpecifique);
    
    $request->validate([
        'code' => 'required|string|max:10|unique:objectif_specifiques,code,' . $objectifSpecifique->id,
        'libelle' => 'required|string|max:255',
        'description' => 'nullable|string',
        'objectif_strategique_id' => 'required|exists:objectif_strategiques,id',
        'owner_id' => 'nullable|exists:users,id',
    ]);

    try {
        $objectifSpecifique->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'description' => $request->description,
            'objectif_strategique_id' => $request->objectif_strategique_id,
            'owner_id' => $request->owner_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Objectif spécifique modifié avec succès !',
            'objectif_specifique' => $objectifSpecifique
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la modification : ' . $e->getMessage()
        ], 500);
    }
});


// Route pour la vue générale
Route::get('/api/vue-generale', function () {
    try {
        $piliers = App\Models\Pilier::with([
            'objectifsStrategiques.owner',
            'objectifsStrategiques.objectifsSpecifiques.owner',
            'owner'
        ])->get();
        
        $data = [];
        
        foreach ($piliers as $pilier) {
            $pilierData = [
                'id' => $pilier->id,
                'code' => $pilier->code,
                'libelle' => $pilier->libelle,
                'taux_avancement' => $pilier->taux_avancement,
                'owner' => $pilier->owner ? $pilier->owner->name : null,
                'objectifs_strategiques' => []
            ];
            
            foreach ($pilier->objectifsStrategiques as $os) {
                $osData = [
                    'id' => $os->id,
                    'code' => $os->code,
                    'libelle' => $os->libelle,
                    'taux_avancement' => $os->taux_avancement,
                    'owner' => $os->owner ? $os->owner->name : null,
                    'objectifs_specifiques' => []
                ];
                
                foreach ($os->objectifsSpecifiques as $osp) {
                    $ospData = [
                        'id' => $osp->id,
                        'code' => $osp->code,
                        'libelle' => $osp->libelle,
                        'taux_avancement' => $osp->taux_avancement,
                        'owner' => $osp->owner ? $osp->owner->name : null,
                    ];
                    
                    $osData['objectifs_specifiques'][] = $ospData;
                }
                
                $pilierData['objectifs_strategiques'][] = $osData;
            }
            
            $data['piliers'][] = $pilierData;
        }
        
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Erreur lors du chargement de la vue générale: ' . $e->getMessage()  
        ], 500);
    }
});

// Routes pour récupérer les taux d'avancement en temps réel
Route::get('/api/piliers/{pilier}/taux-avancement', function (App\Models\Pilier $pilier) {
    return response()->json([
        'success' => true,
        'taux' => $pilier->taux_avancement
    ]);
});

Route::get('/api/objectifs-strategiques/{objectifStrategique}/taux-avancement', function (App\Models\ObjectifStrategique $objectifStrategique) {
    return response()->json([
        'success' => true,
        'taux' => $objectifStrategique->taux_avancement
    ]);
});

Route::get('/api/objectifs-specifiques/{objectifSpecifique}/taux-avancement', function (App\Models\ObjectifSpecifique $objectifSpecifique) {
    return response()->json([
        'success' => true,
        'taux' => $objectifSpecifique->taux_avancement
    ]);
});

