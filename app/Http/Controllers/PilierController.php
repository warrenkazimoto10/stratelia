<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pilier;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Services\AuditLogService;

class PilierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->canCreatePilier()) {
                abort(403, 'Accès non autorisé');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $user = Auth::user();
        
        // Chargement optimisé avec les relations et pagination
        $piliers = Pilier::with(['owner', 'objectifsStrategiques.owner'])
            ->paginate(50);

        // Calcul des statistiques globales
        $stats = [
            'total' => $piliers->count(),
            'total_os' => $piliers->sum(function($p) { return $p->objectifsStrategiques->count(); }),
            'moyenne_progression' => $piliers->count() > 0 ? $piliers->avg('taux_avancement') : 0,
        ];

        return view('piliers.index', compact('piliers', 'stats'));
    }

    public function create()
    {
        // Pas besoin d'users car les piliers n'ont pas d'owner
        return view('piliers.create');
    }

    public function store(Request $request)
    {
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
                'owner_id' => null, // Pas d'owner pour les piliers
            ]);

            // Logger l'action dans l'audit trail
            app(AuditLogService::class)->logCreate($pilier, "Création du pilier {$pilier->code}");

            $message = 'Pilier créé avec succès !';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'pilier' => $pilier
                ]);
            }

            return redirect()->route('piliers.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            $message = 'Erreur lors de la création : ' . $e->getMessage();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', $message);
        }
    }

    public function show(Pilier $pilier)
    {
        $user = Auth::user();
        
        // Charger toujours la hiérarchie en direct pour éviter les incohérences après création/suppression
        $pilier->load([
            'owner',
            'objectifsStrategiques.owner',
            'objectifsStrategiques.objectifsSpecifiques.owner',
        ]);

        return view('piliers.show', compact('pilier'));
    }

    public function edit(Pilier $pilier)
    {
        $user = Auth::user();
        
        if (!$user->isAdminGeneral()) {
            abort(403, 'Accès non autorisé');
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'pilier' => $pilier
            ]);
        }

        return view('piliers.edit', compact('pilier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pilier $pilier)
    {
        Log::info('🔍 [DEBUG] PilierController::update appelé', [
            'pilier_id' => $pilier->id,
            'request_data' => $request->all()
        ]);
        
        try {
            $request->validate([
                'code' => 'required|string|max:50',
                'libelle' => 'required|string|max:255',
                'description' => 'nullable|string',
                'color' => 'nullable|string|max:7',
                // SUPPRIMER owner_id de la validation car les piliers n'ont pas d'owner
            ]);
            
            Log::info('✅ [DEBUG] Validation réussie');
        } catch (\Exception $e) {
            Log::error('❌ [DEBUG] Erreur de validation', ['error' => $e->getMessage()]);
            throw $e;
        }

        $user = Auth::user();
        
        $validationService = app(\App\Services\ValidationService::class);
        $requiresValidation = false;
        $validationData = [];

        // Vérifier si des changements critiques nécessitent une validation
        // Changement de couleur → Validation requise si pilier a des OS
        if ($pilier->color != $request->color && $pilier->needsValidation()) {
            $requiresValidation = true;
            $validationData = [
                'action' => 'change_color',
                'old_color' => $pilier->color,
                'new_color' => $request->color,
                'reason' => 'Modification de la couleur du pilier'
            ];
        }

        // Changement de code → Validation requise (impact structurel)
        if ($pilier->code != $request->code && $pilier->needsValidation()) {
            $requiresValidation = true;
            $validationData = [
                'action' => 'change_code',
                'old_code' => $pilier->code,
                'new_code' => $request->code,
                'reason' => 'Modification du code hiérarchique du pilier'
            ];
        }

        // Si validation requise
        if ($requiresValidation) {
            try {
                $validator = $pilier->getValidator();
                
                if ($validator) {
                    $validation = $validationService->createValidationRequest(
                        'pilier',
                        $pilier->id,
                        $user,
                        $validationData
                    );

                    $message = 'Demande de validation créée. Vous recevrez une notification une fois approuvée.';
                    
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => true,
                            'message' => $message,
                            'requires_validation' => true
                        ]);
                    }

                    return redirect()->back()->with('success', $message);
                }
            } catch (\Exception $e) {
                Log::error('Erreur lors de la création de la demande de validation', [
                    'error' => $e->getMessage(),
                    'pilier_id' => $pilier->id
                ]);
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage()
                    ], 500);
                }

                return redirect()->back()->with('error', $e->getMessage());
            }
        }

        try {
            // Sauvegarder les anciennes valeurs pour l'audit trail
            $oldValues = $pilier->getAttributes();
            
            // Mise à jour directe si pas de validation requise
            $pilier->update([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'color' => $request->color,
            ]);

            // Logger l'action dans l'audit trail
            app(AuditLogService::class)->logUpdate(
                $pilier,
                $oldValues,
                $pilier->getAttributes(),
                "Modification du pilier {$pilier->code}"
            );

            $message = 'Pilier mis à jour avec succès.';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'pilier' => $pilier
                ]);
            }

            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && \Illuminate\Support\Str::startsWith($redirectTo, [url('/'), '/'])) {
                return redirect($redirectTo)->with('success', $message);
            }
            return redirect()->route('piliers.index')->with('success', $message);
            
        } catch (\Exception $e) {
            $message = 'Erreur lors de la mise à jour : ' . $e->getMessage();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 500);
            }

            return redirect()->back()->with('error', $message);
        }
    }

    public function destroy(Request $request, Pilier $pilier)
    {
        $user = Auth::user();
        
        if (!$user->isAdminGeneral()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier s'il y a des objectifs stratégiques liés
        if ($pilier->objectifsStrategiques()->count() > 0) {
            $message = 'Impossible de supprimer ce pilier car il contient des objectifs stratégiques.';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 400);
            }

            return redirect()->route('piliers.index')
                ->with('error', $message);
        }

        // Vérifier s'il y a des sous-actions liées (via la hiérarchie)
        $hasSubActions = false;
        foreach ($pilier->objectifsStrategiques as $objectifStrategique) {
            foreach ($objectifStrategique->objectifsSpecifiques as $objectifSpecifique) {
                if ($objectifSpecifique->actions()->count() > 0) {
                    $hasSubActions = true;
                    break 2;
                }
            }
        }

        if ($hasSubActions) {
            $message = 'Impossible de supprimer ce pilier car il contient des actions et sous-actions.';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 400);
            }

            return redirect()->route('piliers.index')
                ->with('error', $message);
        }

        try {
            // Logger l'action avant suppression
            app(AuditLogService::class)->logDelete($pilier, "Suppression du pilier {$pilier->code}");
            
            // Supprimer directement le pilier (pas de validation requise pour la suppression)
            $pilier->delete();
            
            $message = 'Pilier supprimé avec succès.';
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }

            return redirect()->route('piliers.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            $message = 'Erreur lors de la suppression : ' . $e->getMessage();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 500);
            }

            return redirect()->route('piliers.index')
                ->with('error', $message);
        }
    }
}
