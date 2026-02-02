<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\TimeEntry;
use App\Models\Reporting;
use App\Models\Budget;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\AuditLogService;
use Carbon\Carbon;

class CrudController extends Controller
{
    private AuditLogService $auditLogService;

    public function __construct(AuditLogService $auditLogService)
    {
        $this->middleware('auth');
        $this->auditLogService = $auditLogService;
    }

    // ==================== PILIERS ====================

    /**
     * Créer un pilier
     * POST /api/crud/piliers
     */
    public function createPilier(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->canCreatePilier()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Seuls les administrateurs peuvent créer des piliers.'
            ], 403);
        }

        $request->validate([
            'code' => 'required|string|max:10|unique:piliers',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        try {
            $pilier = Pilier::create([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'color' => $request->color ?? '#007bff',
                'owner_id' => null,
            ]);

            $this->auditLogService->logCreate($pilier, "Création du pilier {$pilier->code}");

            return response()->json([
                'success' => true,
                'message' => 'Pilier créé avec succès',
                'pilier' => $pilier
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur création pilier API', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un pilier
     * PUT /api/crud/piliers/{id}
     */
    public function updatePilier(Request $request, int $id)
    {
        $user = Auth::user();
        $pilier = Pilier::findOrFail($id);
        
        if (!$user->canUpdatePilier()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $request->validate([
            'libelle' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        try {
            $pilier->update($request->only(['libelle', 'description', 'color']));
            
            $this->auditLogService->logUpdate($pilier, "Mise à jour du pilier {$pilier->code}");

            return response()->json([
                'success' => true,
                'message' => 'Pilier mis à jour avec succès',
                'pilier' => $pilier
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour pilier API', [
                'pilier_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un pilier
     * DELETE /api/crud/piliers/{id}
     */
    public function deletePilier(int $id)
    {
        $user = Auth::user();
        $pilier = Pilier::findOrFail($id);
        
        if (!$user->canDeletePilier($pilier)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $code = $pilier->code;
            $pilier->delete();
            
            $this->auditLogService->logDelete('pilier', $id, "Suppression du pilier {$code}");

            return response()->json([
                'success' => true,
                'message' => 'Pilier supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur suppression pilier API', [
                'pilier_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer un pilier par code
     * GET /api/crud/piliers/by-code/{code}
     */
    public function getPilierByCode(string $code)
    {
        $pilier = Pilier::where('code', strtoupper($code))->first();
        
        if (!$pilier) {
            return response()->json([
                'success' => false,
                'message' => 'Pilier non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'pilier' => $pilier,
            'id' => $pilier->id
        ]);
    }

    /**
     * Lister tous les piliers
     * GET /api/crud/piliers
     */
    public function listPiliers()
    {
        try {
            $piliers = Pilier::orderBy('code')->get();
            
            return response()->json([
                'success' => true,
                'piliers' => $piliers
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur liste piliers API', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des piliers : ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== OBJECTIFS STRATÉGIQUES ====================

    /**
     * Créer un objectif stratégique
     * POST /api/crud/objectifs-strategiques
     */
    public function createObjectifStrategique(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->canCreateObjectifStrategique()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Seuls les administrateurs peuvent créer des objectifs stratégiques.'
            ], 403);
        }

        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pilier_id' => 'required|exists:piliers,id',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        try {
            DB::beginTransaction();
            
            $objectifStrategique = ObjectifStrategique::create([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'pilier_id' => $request->pilier_id,
                'owner_id' => $request->owner_id,
            ]);

            $this->auditLogService->logCreate($objectifStrategique, "Création de l'objectif stratégique {$objectifStrategique->code}");
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Objectif stratégique créé avec succès',
                'objectif_strategique' => $objectifStrategique->load(['owner', 'pilier'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création OS API', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un objectif stratégique
     * PUT /api/crud/objectifs-strategiques/{id}
     */
    public function updateObjectifStrategique(Request $request, int $id)
    {
        $user = Auth::user();
        $os = ObjectifStrategique::findOrFail($id);
        
        if (!$user->canUpdateObjectifStrategique()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $request->validate([
            'libelle' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        try {
            $os->update($request->only(['libelle', 'description', 'owner_id']));
            
            $this->auditLogService->logUpdate($os, "Mise à jour de l'objectif stratégique {$os->code}");

            return response()->json([
                'success' => true,
                'message' => 'Objectif stratégique mis à jour avec succès',
                'objectif_strategique' => $os
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour OS API', [
                'os_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un objectif stratégique
     * DELETE /api/crud/objectifs-strategiques/{id}
     */
    public function deleteObjectifStrategique(int $id)
    {
        $user = Auth::user();
        $os = ObjectifStrategique::findOrFail($id);
        
        if (!$user->canDeleteObjectifStrategique($os)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $code = $os->code;
            $os->delete();
            
            $this->auditLogService->logDelete('objectif_strategique', $id, "Suppression de l'objectif stratégique {$code}");

            return response()->json([
                'success' => true,
                'message' => 'Objectif stratégique supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur suppression OS API', [
                'os_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer un OS par code
     * GET /api/crud/objectifs-strategiques/by-code/{code}
     */
    public function getOSByCode(string $code)
    {
        $os = ObjectifStrategique::where('code', strtoupper($code))->first();
        
        if (!$os) {
            return response()->json([
                'success' => false,
                'message' => 'Objectif stratégique non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'objectif_strategique' => $os,
            'id' => $os->id
        ]);
    }

    // ==================== OBJECTIFS SPÉCIFIQUES ====================

    /**
     * Créer un objectif spécifique
     * POST /api/crud/objectifs-specifiques
     */
    public function createObjectifSpecifique(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->canCreateObjectifSpecifique()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'objectif_strategique_id' => 'required|exists:objectif_strategiques,id',
            'owner_id' => 'nullable|exists:users,id',
            'taux_avancement' => 'nullable|numeric|min:0|max:100',
            'date_echeance' => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();
            
            $osp = ObjectifSpecifique::create([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'objectif_strategique_id' => $request->objectif_strategique_id,
                'owner_id' => $request->owner_id,
                'taux_avancement' => $request->taux_avancement ?? 0,
                'date_echeance' => $request->date_echeance,
            ]);

            $this->auditLogService->logCreate($osp, "Création de l'objectif spécifique {$osp->code}");
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Objectif spécifique créé avec succès',
                'objectif_specifique' => $osp->load(['owner', 'objectifStrategique'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création OSP API', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour un objectif spécifique
     * PUT /api/crud/objectifs-specifiques/{id}
     */
    public function updateObjectifSpecifique(Request $request, int $id)
    {
        $user = Auth::user();
        $osp = ObjectifSpecifique::findOrFail($id);
        
        if (!$user->canUpdateObjectifSpecifique($osp)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $request->validate([
            'libelle' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id',
            'date_echeance' => 'nullable|date',
        ]);

        try {
            $osp->update($request->only(['libelle', 'description', 'owner_id', 'date_echeance']));
            
            $this->auditLogService->logUpdate($osp, "Mise à jour de l'objectif spécifique {$osp->code}");

            return response()->json([
                'success' => true,
                'message' => 'Objectif spécifique mis à jour avec succès',
                'objectif_specifique' => $osp
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour OSP API', [
                'osp_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour le taux d'avancement
     * PATCH /api/crud/objectifs-specifiques/{id}/taux-avancement
     */
    public function updateTauxAvancement(Request $request, int $id)
    {
        $user = Auth::user();
        $osp = ObjectifSpecifique::findOrFail($id);
        
        if (!$user->canUpdateProgressionOSP($osp)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $request->validate([
            'taux_avancement' => 'required|numeric|min:0|max:100',
        ]);

        try {
            $ancienTaux = $osp->taux_avancement;
            $osp->update(['taux_avancement' => $request->taux_avancement]);
            
            $this->auditLogService->logUpdate($osp, "Mise à jour progression OSP {$osp->code} : {$ancienTaux}% → {$request->taux_avancement}%");

            return response()->json([
                'success' => true,
                'message' => 'Taux d\'avancement mis à jour avec succès',
                'ancien_taux' => $ancienTaux,
                'nouveau_taux' => $request->taux_avancement,
                'objectif_specifique' => $osp
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour progression OSP API', [
                'osp_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un objectif spécifique
     * DELETE /api/crud/objectifs-specifiques/{id}
     */
    public function deleteObjectifSpecifique(int $id)
    {
        $user = Auth::user();
        $osp = ObjectifSpecifique::findOrFail($id);
        
        if (!$user->canDeleteObjectifSpecifique($osp)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $code = $osp->code;
            $osp->delete();
            
            $this->auditLogService->logDelete('objectif_specifique', $id, "Suppression de l'objectif spécifique {$code}");

            return response()->json([
                'success' => true,
                'message' => 'Objectif spécifique supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur suppression OSP API', [
                'osp_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer un OSP par code
     * GET /api/crud/objectifs-specifiques/by-code/{code}
     */
    public function getOSPByCode(string $code)
    {
        $osp = ObjectifSpecifique::where('code', strtoupper($code))->first();
        
        if (!$osp) {
            return response()->json([
                'success' => false,
                'message' => 'Objectif spécifique non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'objectif_specifique' => $osp,
            'id' => $osp->id
        ]);
    }

    // ==================== TIME ENTRIES ====================

    /**
     * Créer une time entry
     * POST /api/crud/time-entries
     */
    public function createTimeEntry(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i:s',
            'heure_fin' => 'required|date_format:H:i:s|after:heure_debut',
            'description' => 'required|string|max:500',
            'user_id' => 'sometimes|integer|exists:users,id',
            'element_type' => 'nullable|string',
            'element_id' => 'nullable|integer',
        ]);

        try {
            $userId = $request->user_id ?? $user->id;
            
            // Vérifier permissions
            if ($userId !== $user->id && !$user->isAdminGeneral()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès non autorisé'
                ], 403);
            }
            
            // Calculer la durée
            $start = Carbon::parse($request->date . ' ' . $request->heure_debut);
            $end = Carbon::parse($request->date . ' ' . $request->heure_fin);
            $dureeHeures = $start->diffInHours($end, true);
            
            $timeEntry = TimeEntry::create([
                'user_id' => $userId,
                'date' => $request->date,
                'heure_debut' => $request->heure_debut,
                'heure_fin' => $request->heure_fin,
                'duree_heures' => $dureeHeures,
                'description' => $request->description,
                'element_type' => $request->element_type,
                'element_id' => $request->element_id,
                'is_recurring' => false,
            ]);

            $this->auditLogService->logCreate($timeEntry, "Création d'une activité");

            return response()->json([
                'success' => true,
                'message' => 'Activité créée avec succès',
                'time_entry' => $timeEntry
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur création time entry API', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour une time entry
     * PUT /api/crud/time-entries/{id}
     */
    public function updateTimeEntry(Request $request, int $id)
    {
        $user = Auth::user();
        $timeEntry = TimeEntry::findOrFail($id);
        
        // Vérifier permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $request->validate([
            'date' => 'sometimes|date',
            'heure_debut' => 'sometimes|date_format:H:i:s',
            'heure_fin' => 'sometimes|date_format:H:i:s|after:heure_debut',
            'description' => 'sometimes|string|max:500',
        ]);

        try {
            $timeEntry->update($request->only(['date', 'heure_debut', 'heure_fin', 'description']));
            
            $this->auditLogService->logUpdate($timeEntry, "Mise à jour d'une activité");

            return response()->json([
                'success' => true,
                'message' => 'Activité mise à jour avec succès',
                'time_entry' => $timeEntry
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour time entry API', [
                'time_entry_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer une time entry
     * DELETE /api/crud/time-entries/{id}
     */
    public function deleteTimeEntry(int $id)
    {
        $user = Auth::user();
        $timeEntry = TimeEntry::findOrFail($id);
        
        // Vérifier permissions
        if ($timeEntry->user_id !== $user->id && !$user->isAdminGeneral()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $timeEntry->delete();
            
            $this->auditLogService->logDelete('time_entry', $id, "Suppression d'une activité");

            return response()->json([
                'success' => true,
                'message' => 'Activité supprimée avec succès'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur suppression time entry API', [
                'time_entry_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== REPORTINGS ====================

    /**
     * Créer un reporting
     * POST /api/crud/reportings
     */
    public function createReporting(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'semaine_start' => 'required|date',
            'type' => 'required|in:global,element',
            'user_id' => 'sometimes|integer|exists:users,id',
            'element_type' => 'nullable|string|required_if:type,element',
            'element_id' => 'nullable|integer|required_if:type,element',
        ]);

        try {
            $userId = $request->user_id ?? $user->id;
            
            // Vérifier permissions
            if ($userId !== $user->id && !$user->isAdminGeneral()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès non autorisé'
                ], 403);
            }
            
            $reporting = Reporting::create([
                'user_id' => $userId,
                'semaine_start' => $request->semaine_start,
                'type' => $request->type,
                'element_type' => $request->element_type,
                'element_id' => $request->element_id,
                'statut' => 'brouillon',
            ]);

            $this->auditLogService->logCreate($reporting, "Création d'un rapport");

            return response()->json([
                'success' => true,
                'message' => 'Rapport créé avec succès',
                'reporting' => $reporting
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur création reporting API', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création : ' . $e->getMessage()
            ], 500);
        }
    }

    // Les autres méthodes CRUD seront ajoutées progressivement...
}
