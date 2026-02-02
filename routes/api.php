<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PowerBiController;
use App\Http\Controllers\Api\PowerBiObjectifsStrategiquesController;
use App\Http\Controllers\Api\PowerBiObjectifsSpecifiquesController;
use App\Http\Controllers\Api\PowerBiActionsController;
use App\Http\Controllers\Api\PowerBiSousActionsController;
use App\Http\Controllers\Api\PowerBiActivitiesController;
use App\Http\Controllers\Api\SousActionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Routes publiques (sans authentification)
Route::get('/powerbi/api-keys', [PowerBiController::class, 'apiKeys']);

// Routes protégées par clé API
// Rate limiting: 60 requêtes par minute par clé API
Route::middleware(['api.key', 'throttle:60,1'])->group(function () {
    
    // Santé de l'API
    Route::get('/powerbi/health', [PowerBiController::class, 'health']);
    
    // Piliers
    Route::get('/powerbi/piliers', [PowerBiController::class, 'piliers']);
    Route::get('/powerbi/piliers/{code}', [PowerBiController::class, 'pilierDetails']);
    Route::get('/powerbi/piliers/{code}/hierarchy', [PowerBiController::class, 'pilierHierarchy']);
    
    // Objectifs Stratégiques
    Route::get('/powerbi/objectifs-strategiques', [PowerBiObjectifsStrategiquesController::class, 'index']);
    Route::get('/powerbi/objectifs-strategiques/{code}', [PowerBiObjectifsStrategiquesController::class, 'show']);
    Route::get('/powerbi/objectifs-strategiques/{code}/hierarchy', [PowerBiObjectifsStrategiquesController::class, 'hierarchy']);
    
    // Objectifs Spécifiques
    Route::get('/powerbi/objectifs-specifiques', [PowerBiObjectifsSpecifiquesController::class, 'index']);
    Route::get('/powerbi/objectifs-specifiques/{code}', [PowerBiObjectifsSpecifiquesController::class, 'show']);
    Route::get('/powerbi/objectifs-specifiques/{code}/hierarchy', [PowerBiObjectifsSpecifiquesController::class, 'hierarchy']);
    
    // Actions
    Route::get('/powerbi/actions', [PowerBiActionsController::class, 'index']);
    Route::get('/powerbi/actions/{code}', [PowerBiActionsController::class, 'show']);
    Route::get('/powerbi/actions/{code}/hierarchy', [PowerBiActionsController::class, 'hierarchy']);
    
    // Sous-actions
    Route::get('/powerbi/sous-actions', [PowerBiSousActionsController::class, 'index']);
    Route::get('/powerbi/sous-actions/{code}', [PowerBiSousActionsController::class, 'show']);
    Route::get('/powerbi/sous-actions/{code}/hierarchy', [PowerBiSousActionsController::class, 'hierarchy']);
    Route::get('/powerbi/sous-actions/{code}/activities', [PowerBiSousActionsController::class, 'activities']);
    
    // Activités
    Route::get('/powerbi/activities', [PowerBiActivitiesController::class, 'index']);
    Route::get('/powerbi/activities/{id}', [PowerBiActivitiesController::class, 'show']);
});

// API simple pour les sous-actions (sans authentification)
Route::prefix('sous-actions')->group(function () {
    Route::get('/', [SousActionController::class, 'index']);
    Route::get('/hierarchy', [SousActionController::class, 'getHierarchy']);
});

// Route de test pour vérifier que l'API fonctionne
Route::get('/test', function () {
    return response()->json([
        'message' => 'API Stratelia Power BI est opérationnelle',
        'version' => '2.0.0',
        'timestamp' => now()->toISOString()
    ]);
});

// Routes d'export (protégées par authentification)
// Rate limiting: 10 requêtes par minute pour éviter abus
Route::middleware(['auth', 'throttle:10,1'])->prefix('exports')->group(function () {
    Route::post('/reporting/pdf', [\App\Http\Controllers\Api\ExportController::class, 'generateReportingPdf']);
    Route::post('/reporting/batch-pdf', [\App\Http\Controllers\Api\ExportController::class, 'generateBatchReportingPdfs']);
    Route::post('/time-entry/pdf', [\App\Http\Controllers\Api\ExportController::class, 'generateTimeEntryPdf']);
    Route::post('/time-entry/excel', [\App\Http\Controllers\Api\ExportController::class, 'generateTimeEntryExcel']);
});

// Routes CRUD (protégées par authentification)
// Rate limiting: 30 requêtes par minute pour CRUD
Route::middleware(['auth', 'throttle:30,1'])->prefix('crud')->group(function () {
    // Piliers
    Route::get('/piliers', [\App\Http\Controllers\Api\CrudController::class, 'listPiliers']);
    Route::post('/piliers', [\App\Http\Controllers\Api\CrudController::class, 'createPilier']);
    Route::put('/piliers/{id}', [\App\Http\Controllers\Api\CrudController::class, 'updatePilier']);
    Route::delete('/piliers/{id}', [\App\Http\Controllers\Api\CrudController::class, 'deletePilier']);
    Route::get('/piliers/by-code/{code}', [\App\Http\Controllers\Api\CrudController::class, 'getPilierByCode']);
    
    // Objectifs Stratégiques
    Route::post('/objectifs-strategiques', [\App\Http\Controllers\Api\CrudController::class, 'createObjectifStrategique']);
    Route::put('/objectifs-strategiques/{id}', [\App\Http\Controllers\Api\CrudController::class, 'updateObjectifStrategique']);
    Route::delete('/objectifs-strategiques/{id}', [\App\Http\Controllers\Api\CrudController::class, 'deleteObjectifStrategique']);
    Route::get('/objectifs-strategiques/by-code/{code}', [\App\Http\Controllers\Api\CrudController::class, 'getOSByCode']);
    
    // Objectifs Spécifiques
    Route::post('/objectifs-specifiques', [\App\Http\Controllers\Api\CrudController::class, 'createObjectifSpecifique']);
    Route::put('/objectifs-specifiques/{id}', [\App\Http\Controllers\Api\CrudController::class, 'updateObjectifSpecifique']);
    Route::patch('/objectifs-specifiques/{id}/taux-avancement', [\App\Http\Controllers\Api\CrudController::class, 'updateTauxAvancement']);
    Route::delete('/objectifs-specifiques/{id}', [\App\Http\Controllers\Api\CrudController::class, 'deleteObjectifSpecifique']);
    Route::get('/objectifs-specifiques/by-code/{code}', [\App\Http\Controllers\Api\CrudController::class, 'getOSPByCode']);
    
    // Time Entries
    Route::post('/time-entries', [\App\Http\Controllers\Api\CrudController::class, 'createTimeEntry']);
    Route::put('/time-entries/{id}', [\App\Http\Controllers\Api\CrudController::class, 'updateTimeEntry']);
    Route::delete('/time-entries/{id}', [\App\Http\Controllers\Api\CrudController::class, 'deleteTimeEntry']);
    
    // Reportings
    Route::post('/reportings', [\App\Http\Controllers\Api\CrudController::class, 'createReporting']);
});

