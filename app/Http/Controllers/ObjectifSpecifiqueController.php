<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ObjectifSpecifique;
use App\Models\ObjectifStrategique;
use App\Models\User;
use App\Models\Validation;
use App\Services\ProgressionValidationService;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ObjectifSpecifiqueController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->canCreateObjectifSpecifique()) {
                abort(403, 'Accès non autorisé');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdminGeneral()) {
            $objectifsSpecifiques = ObjectifSpecifique::with(['owner', 'objectifStrategique.pilier.owner', 'objectifStrategique.owner'])
                ->paginate(50);
        } elseif ($user->isOwner() || $user->isOwnerOS()) {
            $objectifsSpecifiques = ObjectifSpecifique::with(['owner', 'objectifStrategique.pilier.owner', 'objectifStrategique.owner'])
                ->whereHas('objectifStrategique', function($query) use ($user) {
                    $query->where('owner_id', $user->id);
                })
                ->paginate(50);
        } elseif ($user->isOwnerPIL()) {
            $objectifsSpecifiques = ObjectifSpecifique::where('owner_id', $user->id)
                ->with(['owner', 'objectifStrategique.pilier.owner', 'objectifStrategique.owner'])
                ->paginate(50);
        } else {
            $objectifsSpecifiques = collect();
        }

        return view('objectifs-specifiques.index', compact('objectifsSpecifiques'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if (!$user->canCreateObjectifSpecifique()) {
            abort(403, 'Accès non autorisé');
    }

        // Déterminer les objectifs stratégiques disponibles selon le rôle
        if ($user->isAdminGeneral()) {
            $objectifsStrategiques = ObjectifStrategique::with('pilier')->get();
        } elseif ($user->isOwner() || $user->isOwnerOS()) {
            $objectifsStrategiques = ObjectifStrategique::where('owner_id', $user->id)->with('pilier')->get();
        } else {
            $objectifsStrategiques = collect();
        }

        $users = User::whereHas('role', function($query) {
            $query->whereIn('nom', ['owner', 'owner_os', 'owner_pil']);
        })->get();

        return view('objectifs-specifiques.create', compact('objectifsStrategiques', 'users'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->canCreateObjectifSpecifique()) {
            abort(403, 'Accès non autorisé');
    }

        // Log pour débogage
        Log::info('Données reçues ObjectifSpecifique:', $request->all());
        Log::info('Début de la méthode store ObjectifSpecifique');

        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'objectif_strategique_id' => 'required|exists:objectif_strategiques,id',
            'owner_id' => 'nullable|exists:users,id',
            'taux_avancement' => 'nullable|numeric|min:0|max:100',
            'date_echeance' => 'nullable|date',
            'date_realisation' => 'nullable|date',
        ]);

        Log::info('Validation réussie ObjectifSpecifique');

        try {
            Log::info('Début de la transaction ObjectifSpecifique');
            DB::beginTransaction();

            Log::info('Création de l\'objectif spécifique avec les données:', [
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'objectif_strategique_id' => $request->objectif_strategique_id,
                'owner_id' => $request->owner_id,
            ]);

            $objectifSpecifique = ObjectifSpecifique::create([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'objectif_strategique_id' => $request->objectif_strategique_id,
                'owner_id' => $request->owner_id,
                'taux_avancement' => $request->taux_avancement ?? 0,
                'date_echeance' => $request->date_echeance,
                'date_realisation' => $request->date_realisation,
            ]);

            // Logger l'action dans l'audit trail
            app(AuditLogService::class)->logCreate($objectifSpecifique, "Création de l'objectif spécifique {$objectifSpecifique->code}");

            Log::info('Objectif spécifique créé avec succès, ID:', ['id' => $objectifSpecifique->id]);

            Log::info('Avant commit de la transaction ObjectifSpecifique');
            DB::commit();
            Log::info('Transaction commitée avec succès ObjectifSpecifique');

            // Vérifier si c'est une requête AJAX ou si le header Accept contient JSON
            if ($request->ajax() || $request->wantsJson() || $request->header('Accept') === 'application/json') {
                Log::info('Retour de réponse JSON ObjectifSpecifique');
                return response()->json([
                    'success' => true,
                    'message' => 'Objectif spécifique créé avec succès !',
                    'objectif_specifique' => $objectifSpecifique
                ]);
            }

            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && \Illuminate\Support\Str::startsWith($redirectTo, [url('/'), '/'])) {
                return redirect($redirectTo)->with('success', 'Objectif spécifique créé avec succès !');
            }
            return redirect()->route('objectifs-specifiques.index')
                ->with('success', 'Objectif spécifique créé avec succès !');

        } catch (\Exception $e) {
            Log::error('Erreur dans la méthode store ObjectifSpecifique:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            DB::rollback();
            
            // Vérifier si c'est une requête AJAX ou si le header Accept contient JSON
            if ($request->ajax() || $request->wantsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création : ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création : ' . $e->getMessage());
        }
    }

    public function getHistory(ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        
        // Vérifier les permissions : admin ou owner peuvent voir l'historique
        if (!$user->isAdminGeneral() && $objectifSpecifique->owner_id !== $user->id) {
            $osOwner = $objectifSpecifique->objectifStrategique?->owner_id;
            if ($osOwner !== $user->id) {
                abort(403, 'Accès non autorisé à l\'historique de cet objectif spécifique');
            }
        }
        
        // Récupérer les logs d'audit pour cet OSP (modifications de l'objectif)
        $auditLogs = \App\Models\AuditLog::where('model_type', ObjectifSpecifique::class)
            ->where('model_id', $objectifSpecifique->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // Récupérer les validations liées à cet OSP (demandes et décisions)
        $validationLogs = \App\Models\Validation::byElement('objectif_specifique', $objectifSpecifique->id)
            ->with(['requestedBy', 'validatedBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Formater les logs d'audit (progression, statut, etc.)
        $formattedAuditLogs = $auditLogs->map(function ($log) {
            $description = $log->description ?? $log->action ?? '';

            // Améliorer la description selon le type d'action
            if ($log->action === 'update' && $log->old_values && $log->new_values) {
                $oldValues = $log->old_values;
                $newValues = $log->new_values;
                
                // Modification de progression
                if (isset($oldValues['taux_avancement']) && isset($newValues['taux_avancement'])) {
                    $oldProgress = number_format($oldValues['taux_avancement'], 1);
                    $newProgress = number_format($newValues['taux_avancement'], 1);
                    $description = "Progression modifiée de {$oldProgress}% à {$newProgress}%";
                    
                    if (!empty($log->raison)) {
                        $description .= " (raison : {$log->raison})";
                    }
                }
                // Changement de statut de validation
                elseif (isset($oldValues['statut_validation']) && isset($newValues['statut_validation'])) {
                    $oldStatus = $oldValues['statut_validation'];
                    $newStatus = $newValues['statut_validation'];
                    if ($newStatus === 'valide') {
                        $description = "Objectif validé à 100%";
                    } elseif ($newStatus === 'en_attente') {
                        $description = "Objectif mis en attente de validation";
                    } elseif ($newStatus === 'refuse') {
                        $description = "Validation refusée pour cet objectif";
                    }
                }
            }

            // Nettoyer les descriptions techniques peu parlantes
            if (str_contains($description, 'objectifs-specifiques.update-taux-avancement')) {
                $description = 'Progression de l’objectif mise à jour';
            }

            if ($description === 'create') {
                $description = 'Création de l’objectif spécifique';
            } elseif ($description === 'update') {
                $description = 'Modification de l’objectif spécifique';
            }
            
            return [
                'id' => $log->id,
                'type' => 'audit',
                'action' => $log->action,
                'description' => $description,
                'user_name' => $log->user ? $log->user->name : 'Système',
                'user_email' => $log->user ? $log->user->email : null,
                'created_at' => $log->created_at->format('d/m/Y à H:i'),
                'created_at_full' => $log->created_at->toDateTimeString(),
                'meta' => [
                    'raison' => $log->raison,
                    'old_values' => $log->old_values,
                    'new_values' => $log->new_values,
                ],
            ];
        });

        // Formater les validations (demandes / approbations / refus)
        $formattedValidationLogs = $validationLogs->flatMap(function ($validation) {
            $entries = collect();

            // Entrée pour la demande initiale
            $requestedAt = $validation->requested_at ?? $validation->created_at;
            if ($requestedAt) {
                $baseDescription = '';
                if ($validation->type === 'completion') {
                    $current = $validation->current_value ?? 99;
                    $baseDescription = "Demande d'achèvement de {$current}% à 100%";
                } elseif ($validation->type === 'progression_decrease') {
                    $from = $validation->current_value ?? '?';
                    $to = $validation->requested_value ?? '?';
                    $baseDescription = "Demande de diminution de progression de {$from}% à {$to}%";
                } else {
                    $baseDescription = "Demande de validation ({$validation->type})";
                }

                $entries->push([
                    'id' => 'validation_req_'.$validation->id,
                    'type' => 'validation',
                    'action' => 'validation_request',
                    'description' => $baseDescription,
                    'user_name' => $validation->requestedBy?->name ?? 'Utilisateur inconnu',
                    'user_email' => $validation->requestedBy?->email,
                    'created_at' => $requestedAt->format('d/m/Y à H:i'),
                    'created_at_full' => $requestedAt->toDateTimeString(),
                    'meta' => [
                        'status' => $validation->status,
                        'reason' => $validation->reason,
                    ],
                ]);
            }

            // Entrée pour la décision (si validée / rejetée)
            if ($validation->validated_at) {
                $statusLabel = $validation->isApproved()
                    ? 'Validation approuvée'
                    : ($validation->isRejected() ? 'Validation refusée' : 'Validation mise à jour');

                $details = '';
                if ($validation->type === 'completion' && $validation->isApproved()) {
                    $details = " – progression confirmée à 100%";
                } elseif ($validation->type === 'progression_decrease') {
                    $from = $validation->current_value ?? '?';
                    $to = $validation->requested_value ?? '?';
                    $details = " – progression passée de {$from}% à {$to}%";
                }

                $entries->push([
                    'id' => 'validation_dec_'.$validation->id,
                    'type' => 'validation',
                    'action' => 'validation_decision',
                    'description' => $statusLabel . $details,
                    'user_name' => $validation->validatedBy?->name ?? 'Validateur inconnu',
                    'user_email' => $validation->validatedBy?->email,
                    'created_at' => $validation->validated_at->format('d/m/Y à H:i'),
                    'created_at_full' => $validation->validated_at->toDateTimeString(),
                    'meta' => [
                        'status' => $validation->status,
                        'comments' => $validation->comments,
                        'rejection_reason' => $validation->rejection_reason,
                    ],
                ]);
            }

            return $entries;
        });

        // Fusionner les deux sources et trier par date décroissante
        $allLogs = $formattedAuditLogs
            ->merge($formattedValidationLogs)
            ->sortByDesc('created_at_full')
            ->values();

        // Paginer manuellement la timeline fusionnée
        $perPage = 20;
        $page = (int) request()->input('page', 1);
        $total = $allLogs->count();
        $pageItems = $allLogs->slice(($page - 1) * $perPage, $perPage)->values();
        
        return response()->json([
            'success' => true,
            'logs' => $pageItems,
            'pagination' => [
                'current_page' => $page,
                'last_page' => (int) ceil(max($total, 1) / $perPage),
                'per_page' => $perPage,
                'total' => $total,
            ]
        ]);
    }

    /**
     * Page dédiée pour afficher l'historique d'un OSP (remplace la modale).
     */
    public function historyPage(ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        if (!$user->isAdminGeneral() && $objectifSpecifique->owner_id !== $user->id) {
            $osOwner = $objectifSpecifique->objectifStrategique?->owner_id;
            if ($osOwner !== $user->id) {
                abort(403, 'Accès non autorisé à l\'historique de cet objectif spécifique');
            }
        }
        $objectifSpecifique->load(['objectifStrategique.pilier']);
        return view('objectifs-specifiques.history', compact('objectifSpecifique'));
    }

    public function show(ObjectifSpecifique $objectifSpecifique)
    {
        // Tous les utilisateurs authentifiés peuvent voir les détails d'un OSP (lecture seule)
        // Les permissions sont vérifiées uniquement pour les actions CRUD dans la vue

        $objectifSpecifique->load([
            'owner', 
            'objectifStrategique.pilier',
            'objectifStrategique.owner',
            'objectifStrategique.pilier.owner'
        ]);

        return view('objectifs-specifiques.show', compact('objectifSpecifique'));
    }

    public function edit(ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        
        if (!$user->canCreateObjectifSpecifique()) {
            abort(403, 'Accès non autorisé');
        }

        if (($user->isOwner() || $user->isOwnerPIL()) && $objectifSpecifique->owner_id !== $user->id) {
            abort(403, 'Accès non autorisé');
    }

        // Déterminer les objectifs stratégiques disponibles selon le rôle
        if ($user->isAdminGeneral()) {
            $objectifsStrategiques = ObjectifStrategique::with('pilier')->get();
        } elseif ($user->isOwner() || $user->isOwnerOS()) {
            $objectifsStrategiques = ObjectifStrategique::byOwner($user->id)->with('pilier')->get();
        } else {
            $objectifsStrategiques = collect();
        }

        $users = User::whereHas('role', function($query) {
            $query->whereIn('nom', ['owner', 'owner_os', 'owner_pil']);
        })->get();

        // Si requête AJAX, retourner JSON
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'objectif_specifique' => $objectifSpecifique->load(['objectifStrategique.pilier', 'owner']),
                'objectifs_strategiques' => $objectifsStrategiques,
                'users' => $users,
            ]);
        }

        return view('objectifs-specifiques.edit', compact('objectifSpecifique', 'objectifsStrategiques', 'users'));
    }

    public function update(Request $request, ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        
        if (!$user->canCreateObjectifSpecifique()) {
            abort(403, 'Accès non autorisé');
        }

        if ($user->isOwnerPIL() && $objectifSpecifique->owner_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        try {
        $request->validate([
                'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'objectif_strategique_id' => 'required|exists:objectif_strategiques,id',
            'owner_id' => 'nullable|exists:users,id',
            'taux_avancement' => 'nullable|numeric|min:0|max:100',
            'date_echeance' => 'nullable|date',
            'date_realisation' => 'nullable|date',
        ]);
            
            // Vérifier l'unicité du code manuellement (sauf pour l'OSP actuel)
            $codeExists = ObjectifSpecifique::where('code', $request->code)
                ->where('id', '!=', $objectifSpecifique->id)
                ->exists();
            
            if ($codeExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le code ' . $request->code . ' est déjà utilisé par un autre objectif spécifique.'
                ], 422);
            }

            $oldValues = $objectifSpecifique->getAttributes();

        $objectifSpecifique->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'description' => $request->description,
            'objectif_strategique_id' => $request->objectif_strategique_id,
            'owner_id' => $request->owner_id,
            'taux_avancement' => $request->taux_avancement ?? $objectifSpecifique->taux_avancement,
            'date_echeance' => $request->date_echeance,
            // date_realisation n'est pas modifiée depuis le formulaire - elle est gérée automatiquement lorsque la progression passe à 100%
            // 'date_realisation' => $request->date_realisation,
        ]);

            // Logger l'action dans l'audit trail
            app(AuditLogService::class)->logUpdate(
                $objectifSpecifique,
                $oldValues,
                $objectifSpecifique->getAttributes(),
                "Modification de l'objectif spécifique {$objectifSpecifique->code}"
            );

            // Si requête AJAX, retourner JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Objectif spécifique mis à jour avec succès !',
                    'objectif_specifique' => $objectifSpecifique->load(['objectifStrategique.pilier', 'owner']),
                ]);
            }

            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && \Illuminate\Support\Str::startsWith($redirectTo, [url('/'), '/'])) {
                return redirect($redirectTo)->with('success', 'Objectif spécifique mis à jour avec succès !');
            }
            return redirect()->route('objectifs-specifiques.index')
                ->with('success', 'Objectif spécifique mis à jour avec succès !');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors(),
                ], 422);
            }
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la modification : ' . $e->getMessage(),
                ], 500);
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    public function destroy(ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        
        if (!$user->canCreateObjectifSpecifique()) {
            abort(403, 'Accès non autorisé');
        }

        if ($user->isOwnerPIL() && $objectifSpecifique->owner_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        // Logger l'action avant suppression
        app(AuditLogService::class)->logDelete($objectifSpecifique, "Suppression de l'objectif spécifique {$objectifSpecifique->code}");

        $objectifSpecifique->update(['actif' => false]);

        return redirect()->route('objectifs-specifiques.index')
            ->with('success', 'Objectif spécifique supprimé avec succès !');
    }

    /**
     * Mettre à jour le taux d'avancement d'un objectif spécifique
     */
    public function updateTauxAvancement(Request $request, ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        
        // Vérifier les permissions : seul admin_general et owner OSP peuvent modifier la progression
        if (!$user->canUpdateProgressionOSP($objectifSpecifique)) {
            abort(403, 'Accès non autorisé. Seuls l\'administrateur général et le propriétaire de cet objectif spécifique peuvent modifier la progression.');
        }

        $validationRules = [
            'taux_avancement' => 'required|numeric|min:0|max:100',
        ];

        $oldTaux = $objectifSpecifique->taux_avancement;
        $newProgress = $request->taux_avancement;
        $isDecrease = $newProgress < $oldTaux;
        
        // Vérifier si l'OSP est verrouillé et si on tente de diminuer
        if ($objectifSpecifique->isLocked() && $isDecrease) {
            // Vérifier les permissions pour diminuer un OSP verrouillé
            if (!$objectifSpecifique->canDecreaseProgress($user)) {
                abort(403, 'Accès non autorisé. Seuls l\'administrateur général et le propriétaire de l\'objectif stratégique parent peuvent diminuer la progression d\'un objectif validé à 100%.');
            }
            
            // Si autorisé, la raison est obligatoire
            $validationRules['raison'] = 'required|string|min:10|max:1000';
        }
        
        $request->validate($validationRules);
        
        DB::beginTransaction();
        try {
            // Si progression = 100%
            if ($newProgress >= 100) {
                // Utiliser le service pour gérer la validation
                $progressionService = new ProgressionValidationService();
                $progressionService->handleProgressionCompletion($objectifSpecifique, $user, $oldTaux, $newProgress);
            } else {
                // Progression < 100% → comportement normal
                // Si on était en attente, annuler la validation
                if ($objectifSpecifique->statut_validation === 'en_attente') {
                    Validation::where('element_type', 'objectif_specifique')
                        ->where('element_id', $objectifSpecifique->id)
                        ->where('status', 'pending')
                        ->where('type', 'completion')
                        ->update(['status' => 'cancelled']);
                }
        
                $updateData = [
                    'taux_avancement' => $newProgress,
                    'statut_validation' => 'aucune',
                    'taux_avancement_avant_validation' => null,
                    'date_realisation' => null
                ];
                
                // Si c'est une diminution d'un OSP verrouillé, réinitialiser le statut de validation
                if ($objectifSpecifique->isLocked() && $isDecrease) {
                    $updateData['statut_validation'] = 'aucune';
                    $updateData['date_validation_100'] = null;
                    $updateData['valide_par'] = null;
                }
                
                $objectifSpecifique->update($updateData);
                
                // Logger TOUTES les modifications de progression
                $auditService = app(\App\Services\AuditLogService::class);
                if ($isDecrease && $request->has('raison') && !empty($request->raison)) {
                    // Diminution avec raison
                    $auditService->logUpdate(
                        $objectifSpecifique,
                        ['taux_avancement' => $oldTaux],
                        ['taux_avancement' => $newProgress],
                        "Progression diminuée de {$oldTaux}% à {$newProgress}%",
                        null,
                        $request->raison
                    );
                } else {
                    // Augmentation ou diminution sans raison (cas normal)
                    $auditService->logUpdate(
                        $objectifSpecifique,
                        ['taux_avancement' => $oldTaux],
                        ['taux_avancement' => $newProgress],
                        "Progression modifiée de {$oldTaux}% à {$newProgress}%"
                    );
                }
                
                // Propagation vers parents
                $objectifSpecifique->updateTauxAvancement();
            }
            
            DB::commit();

        // Recharger pour obtenir les taux calculés des parents
        $objectifSpecifique->refresh();
        $objectifStrategique = $objectifSpecifique->objectifStrategique;
        $pilier = $objectifStrategique ? $objectifStrategique->pilier : null;

            // #region agent log
            try {
                $debugPayload = [
                    'sessionId'    => 'debug-session',
                    'runId'        => 'pre-fix-os-progress',
                    'hypothesisId' => 'H-cache',
                    'location'     => 'ObjectifSpecifiqueController@updateTauxAvancement:afterRefresh',
                    'message'      => 'Post-refresh taux values',
                    'data'         => [
                        'osp_id'                    => $objectifSpecifique->id,
                        'osp_taux'                  => $objectifSpecifique->taux_avancement,
                        'os_id'                     => $objectifStrategique?->id,
                        'os_taux_column'            => $objectifStrategique?->getOriginal('taux_avancement'),
                        'pilier_id'                 => $pilier?->id,
                        'pilier_taux_column'        => $pilier?->getOriginal('taux_avancement'),
                    ],
                    'timestamp'    => now()->getTimestampMs(),
                ];
                @file_put_contents(
                    base_path('.cursor/debug.log'),
                    json_encode($debugPayload) . PHP_EOL,
                    FILE_APPEND
                );
            } catch (\Throwable $e) {
                // Ne jamais casser l'exécution pour les logs de debug
            }
            // #endregion agent log

            // Émettre un événement JavaScript pour la mise à jour en temps réel
            // Cet événement sera écouté par le script global dans app.blade.php
            $progressData = [
                'element_type' => 'objectif_specifique',
                'element_id' => $objectifSpecifique->id,
                'taux_avancement' => $objectifSpecifique->taux_avancement,
                'objectif_strategique_id' => $objectifStrategique?->id,
                'objectif_strategique_taux' => $objectifStrategique ? $objectifStrategique->getCalculatedTauxAvancement() : null,
                'pilier_id' => $pilier?->id,
                'pilier_taux' => $pilier ? $pilier->getCalculatedTauxAvancement() : null,
                'timestamp' => now()->timestamp,
            ];

            // #region agent log
            try {
                $debugPayload2 = [
                    'sessionId'    => 'debug-session',
                    'runId'        => 'pre-fix-os-progress',
                    'hypothesisId' => 'H-cache',
                    'location'     => 'ObjectifSpecifiqueController@updateTauxAvancement:progressData',
                    'message'      => 'Progress data sent to frontend',
                    'data'         => $progressData,
                    'timestamp'    => now()->getTimestampMs(),
                ];
                @file_put_contents(
                    base_path('.cursor/debug.log'),
                    json_encode($debugPayload2) . PHP_EOL,
                    FILE_APPEND
                );
            } catch (\Throwable $e) {
                // Ignorer les erreurs de logging
            }
            // #endregion agent log
            
            // Stocker dans le cache pour synchronisation multi-navigateurs
            $updates = \Illuminate\Support\Facades\Cache::get('progress_updates', []);
            $updates[] = $progressData;
            // Garder seulement les 50 dernières mises à jour
            if (count($updates) > 50) {
                $updates = array_slice($updates, -50);
            }
            \Illuminate\Support\Facades\Cache::put('progress_updates', $updates, now()->addMinutes(10));

            if ($request->ajax() || $request->wantsJson()) {
                $response = [
                    'success' => true,
                    'message' => $newProgress >= 100 && $objectifSpecifique->statut_validation === 'en_attente' 
                        ? 'Progression figée à 99% en attente de validation' 
                        : 'Taux d\'avancement mis à jour avec succès',
                    'updated_taux' => [
                        'objectif_specifique'   => $objectifSpecifique->taux_avancement,
                        'objectif_strategique'  => $objectifStrategique ? $objectifStrategique->getCalculatedTauxAvancement() : 0,
                        'pilier'                => $pilier ? $pilier->getCalculatedTauxAvancement() : 0,
                    ],
                    'statut_validation' => $objectifSpecifique->statut_validation,
                    'progress_data'     => $progressData, // Inclure les données pour la mise à jour en temps réel
                ];
                
                // Émettre l'événement JavaScript pour la mise à jour en temps réel
                return response()->json($response)->header('X-Progress-Event', json_encode($progressData));
            }

            return redirect()->back()
                ->with('success', 'Taux d\'avancement mis à jour avec succès !');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour du taux d\'avancement', [
                'error' => $e->getMessage(),
                'osp_id' => $objectifSpecifique->id
            ]);

        if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
                ], 500);
        }

        return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du taux d\'avancement');
        }
    }

    /**
     * Valider le passage à 100% d'un objectif spécifique
     */
    public function validerCompletion(Request $request, ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        
        $validation = Validation::pending()
            ->where('element_type', 'objectif_specifique')
            ->where('element_id', $objectifSpecifique->id)
            ->where('type', 'completion')
            ->first();
        
        if (!$validation) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune validation en attente trouvée'
            ], 404);
        }
        
        // Vérifier que l'utilisateur peut valider (utiliser canBeValidatedBy au lieu de validated_by qui est NULL avant validation)
        if (!$validation->canBeValidatedBy($user)) {
            abort(403, 'Vous n\'êtes pas autorisé à valider cette demande');
        }
        
        DB::beginTransaction();
        try {
            // Approuver la validation
            $validation->update([
                'status' => 'approved',
                'validated_at' => now()
            ]);
            
            // Passer l'OSP à 100%
            $objectifSpecifique->update([
                'taux_avancement' => 100,
                'statut_validation' => 'valide',
                'date_realisation' => now(),
                'date_validation_100' => now(),
                'valide_par' => $user->id,
                'taux_avancement_avant_validation' => null // Nettoyer
            ]);
            
            // Propagation vers parents
            $objectifSpecifique->updateTauxAvancement();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Objectif spécifique validé et passé à 100%'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la validation', [
                'error' => $e->getMessage(),
                'validation_id' => $validation->id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rejeter le passage à 100% d'un objectif spécifique
     */
    public function rejeterCompletion(Request $request, ObjectifSpecifique $objectifSpecifique)
    {
        $user = Auth::user();
        
        $validation = Validation::pending()
            ->where('element_type', 'objectif_specifique')
            ->where('element_id', $objectifSpecifique->id)
            ->where('type', 'completion')
            ->first();
        
        if (!$validation) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune validation en attente trouvée'
            ], 404);
        }
        
        // Vérifier que l'utilisateur peut valider (utiliser canBeValidatedBy au lieu de validated_by qui est NULL avant validation)
        if (!$validation->canBeValidatedBy($user)) {
            abort(403, 'Vous n\'êtes pas autorisé à rejeter cette demande');
        }
        
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500'
        ]);
        
        DB::beginTransaction();
        try {
            // Récupérer l'ancienne valeur depuis le champ OSP ou validation_data
            $ancienneValeur = $objectifSpecifique->taux_avancement_avant_validation 
                ?? ($validation->validation_data['ancienne_valeur'] ?? 0);
            
            // Rejeter la validation
            $validation->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'validated_at' => now()
            ]);
            
            // Restaurer l'ancienne valeur (ex: 25%)
            $objectifSpecifique->update([
                'taux_avancement' => $ancienneValeur,
                'statut_validation' => 'refuse',
                'taux_avancement_avant_validation' => null, // Nettoyer
                'date_realisation' => null // Retirer la date si elle était définie
            ]);
            
            // Propagation vers parents avec la valeur restaurée
            $objectifSpecifique->updateTauxAvancement();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Validation rejetée. Progression restaurée à ' . $ancienneValeur . '%'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors du rejet', [
                'error' => $e->getMessage(),
                'validation_id' => $validation->id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet: ' . $e->getMessage()
            ], 500);
        }
    }
}
