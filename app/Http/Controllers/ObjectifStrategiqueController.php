<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ObjectifStrategique;
use App\Models\Pilier;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ObjectifSpecifique;
use App\Notifications\ObjectifStrategiqueAssigned;
use App\Services\AuditLogService;

class ObjectifStrategiqueController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            /** @var User $user */
            $user = Auth::user();
            if (!$user->canCreateObjectifStrategique()) {
                abort(403, 'Accès non autorisé');
            }
            return $next($request);
        })->only(['create', 'store']);
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        
        if ($user->isAdminGeneral()) {
            $objectifsStrategiques = ObjectifStrategique::with(['owner', 'pilier.owner'])
                ->paginate(50);
        } elseif ($user->isOwner() || $user->isOwnerOS()) {
            $objectifsStrategiques = ObjectifStrategique::byOwner($user->id)
                ->with(['owner', 'pilier.owner'])
                ->paginate(50);
        } else {
            $objectifsStrategiques = collect();
        }

        return view('objectifs-strategiques.index', compact('objectifsStrategiques'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isAdminGeneral()) {
            abort(403, 'Accès non autorisé');
        }

        $piliers = Pilier::get();
        $users = User::whereHas('role', function($query) {
            $query->whereIn('nom', ['admin_general', 'owner', 'owner_os']);
        })->get();

        return view('objectifs-strategiques.create', compact('piliers', 'users'));
    }

    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if (!$user->isAdminGeneral()) {
            abort(403, 'Accès non autorisé');
        }

        // Log pour débogage
        Log::info('Données reçues:', $request->all());
        Log::info('Début de la méthode store');

        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pilier_id' => 'required|exists:piliers,id',
            'owner_id' => 'nullable|exists:users,id',
            'objectifs_specifiques' => 'nullable|array',
            'objectifs_specifiques.*.code' => 'nullable|string|max:10',
            'objectifs_specifiques.*.libelle' => 'nullable|string|max:255',
            'objectifs_specifiques.*.description' => 'nullable|string',
            'objectifs_specifiques.*.owner_id' => 'nullable|exists:users,id',
        ]);

        Log::info('Validation réussie');

        try {
            Log::info('Début de la transaction');
            DB::beginTransaction();

            Log::info('Création de l\'objectif stratégique avec les données:', [
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'pilier_id' => $request->pilier_id,
                'owner_id' => $request->owner_id,
            ]);

            $objectifStrategique = ObjectifStrategique::create([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'pilier_id' => $request->pilier_id,
                'owner_id' => $request->owner_id,
            ]);

            // Logger l'action dans l'audit trail
            app(AuditLogService::class)->logCreate($objectifStrategique, "Création de l'objectif stratégique {$objectifStrategique->code}");

            Log::info('Objectif stratégique créé avec succès, ID:', ['id' => $objectifStrategique->id]);

            // Créer les objectifs spécifiques si fournis
            if ($request->has('objectifs_specifiques') && is_array($request->objectifs_specifiques)) {
                Log::info('Création des objectifs spécifiques');
                foreach ($request->objectifs_specifiques as $objectifSpecifiqueData) {
                    if (!empty($objectifSpecifiqueData['libelle'])) {
                        ObjectifSpecifique::create([
                            'code' => $objectifSpecifiqueData['code'] ?? '',
                            'libelle' => $objectifSpecifiqueData['libelle'],
                            'description' => $objectifSpecifiqueData['description'] ?? null,
                            'objectif_strategique_id' => $objectifStrategique->id,
                            'owner_id' => $objectifSpecifiqueData['owner_id'] ?? null,
                        ]);
                    }
                }
            }

            Log::info('Avant commit de la transaction');
            DB::commit();
            Log::info('Transaction commitée avec succès');

            // Envoyer une notification à l'utilisateur assigné si un owner est spécifié
            if ($request->owner_id) {
                $owner = User::find($request->owner_id);
                if ($owner) {
                    $owner->notify(new ObjectifStrategiqueAssigned($objectifStrategique));
                    Log::info('Notification envoyée à l\'utilisateur:', ['user_id' => $owner->id, 'user_name' => $owner->name]);
                }
            }

            // Vérifier si c'est une requête AJAX ou si le header Accept contient JSON
            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => true,
                    'message' => 'Objectif stratégique créé avec succès !',
                    'objectif_strategique' => $objectifStrategique->load(['owner', 'pilier'])
                ]);
            }

            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && \Illuminate\Support\Str::startsWith($redirectTo, [url('/'), '/'])) {
                return redirect($redirectTo)->with('success', 'Objectif stratégique créé avec succès !');
            }
            return redirect()->route('objectifs-strategiques.index')
                ->with('success', 'Objectif stratégique créé avec succès !');

        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de l\'objectif stratégique:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            DB::rollBack();

            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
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

    public function show(ObjectifStrategique $objectifStrategique)
    {
        // Tous les utilisateurs authentifiés peuvent voir les détails d'un OS (lecture seule)
        // Les permissions sont vérifiées uniquement pour les actions CRUD dans la vue
        /** @var User $user */
        $user = Auth::user();

        // Charger les relations de base
        $objectifStrategique->load(['owner', 'pilier']);

        // Filtrer les objectifs spécifiques selon l'utilisateur courant :
        // - Admin général : voit tous les OSP de l'OS
        // - Autres utilisateurs : uniquement les OSP dont ils sont propriétaires
        if ($user->isAdminGeneral()) {
            $objectifsSpecifiques = $objectifStrategique->objectifsSpecifiques()
                ->with('owner')
                ->get();
        } else {
            $objectifsSpecifiques = $objectifStrategique->objectifsSpecifiques()
                ->byOwner($user->id)
                ->with('owner')
                ->get();
        }

        return view('objectifs-strategiques.show', compact('objectifStrategique', 'objectifsSpecifiques'));
    }

    public function edit(ObjectifStrategique $objectifStrategique)
    {
        /** @var User $user */
        $user = Auth::user();
        
        // Vérifier les permissions : seul l'admin ou le owner peut éditer
        if (!$user->canEditObjectifStrategique($objectifStrategique)) {
            abort(403, 'Accès non autorisé. Seuls l\'administrateur général et le propriétaire de cet objectif stratégique peuvent le modifier.');
        }

        $piliers = Pilier::all();
        $users = User::whereHas('role', function($query) {
            $query->whereIn('nom', ['admin_general', 'owner', 'owner_os']);
        })->get();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'objectif_strategique' => $objectifStrategique,
                'piliers' => $piliers,
                'users' => $users
            ]);
        }

        return view('objectifs-strategiques.edit', compact('objectifStrategique', 'piliers', 'users'));
    }

    public function update(Request $request, ObjectifStrategique $objectifStrategique)
    {
        /** @var User $user */
        $user = Auth::user();
        
        // Vérifier les permissions : seul l'admin ou le owner peut modifier
        if (!$user->canEditObjectifStrategique($objectifStrategique)) {
            abort(403, 'Accès non autorisé. Seuls l\'administrateur général et le propriétaire de cet objectif stratégique peuvent le modifier.');
        }

        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pilier_id' => 'required|exists:piliers,id',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        $validationService = app(\App\Services\ValidationService::class);

        // Vérifier si des changements critiques nécessitent une validation
        $requiresValidation = false;
        $validationData = [];

        // Changement de propriétaire
        if ($objectifStrategique->owner_id != $request->owner_id) {
            $requiresValidation = true;
            $validationData = [
                'action' => 'change_owner',
                'old_owner_id' => $objectifStrategique->owner_id,
                'new_owner_id' => $request->owner_id,
                'reason' => 'Changement de propriétaire de l\'objectif stratégique'
            ];
        }

        // Changement de pilier (impact structurel)
        if ($objectifStrategique->pilier_id != $request->pilier_id) {
            $requiresValidation = true;
            $validationData = [
                'action' => 'change_structure',
                'old_pilier_id' => $objectifStrategique->pilier_id,
                'new_pilier_id' => $request->pilier_id,
                'reason' => 'Changement de pilier pour l\'objectif stratégique'
            ];
        }

        // Si validation requise
        if ($requiresValidation) {
            try {
                $validation = $validationService->createValidationRequest(
                    'objectif_strategique',
                    $objectifStrategique->id,
                    $user,
                    $validationData
                );

                return redirect()->back()->with('success', 
                    'Demande de validation créée. Vous recevrez une notification une fois approuvée.'
                );
            } catch (\Exception $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }
        }

        // Mise à jour directe si pas de validation requise
        try {
            $oldOwnerId = $objectifStrategique->owner_id;
            $oldValues = $objectifStrategique->getAttributes();
            
            $objectifStrategique->update([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'description' => $request->description,
                'pilier_id' => $request->pilier_id,
                'owner_id' => $request->owner_id,
            ]);

            // Logger l'action dans l'audit trail
            app(AuditLogService::class)->logUpdate(
                $objectifStrategique,
                $oldValues,
                $objectifStrategique->getAttributes(),
                "Modification de l'objectif stratégique {$objectifStrategique->code}"
            );

            // Envoyer une notification si le propriétaire a changé
            if ($oldOwnerId != $request->owner_id && $request->owner_id) {
                $newOwner = User::find($request->owner_id);
                if ($newOwner) {
                    $newOwner->notify(new ObjectifStrategiqueAssigned($objectifStrategique));
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Objectif stratégique mis à jour avec succès !',
                    'objectif_strategique' => $objectifStrategique,
                ]);
            }

            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && \Illuminate\Support\Str::startsWith($redirectTo, [url('/'), '/'])) {
                return redirect($redirectTo)->with('success', 'Objectif stratégique mis à jour avec succès !');
            }
            return redirect()->route('objectifs-strategiques.index')
                ->with('success', 'Objectif stratégique mis à jour avec succès !');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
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

    public function destroy(Request $request, $objectif_strategique)
    {
        /** @var User $user */
        $user = Auth::user();

        // Récupérer l'objectif stratégique manuellement pour éviter l'erreur "No query results"
        $objectifStrategique = ObjectifStrategique::find($objectif_strategique);

        if (!$objectifStrategique) {
            $message = 'Objectif stratégique introuvable ou déjà supprimé.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 404);
            }

            return redirect()->route('objectifs-strategiques.index')
                ->with('error', $message);
        }

        // Vérifier les permissions : seul l'admin ou le owner peut supprimer
        if (!$user->canDeleteObjectifStrategique($objectifStrategique)) {
            abort(403, 'Accès non autorisé. Seuls l\'administrateur général et le propriétaire de cet objectif stratégique peuvent le supprimer.');
        }

        // Empêcher la suppression si des objectifs spécifiques existent
        if ($objectifStrategique->objectifsSpecifiques()->count() > 0) {
            $message = 'Impossible de supprimer cet objectif stratégique car il contient des objectifs spécifiques.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()->route('objectifs-strategiques.index')
                ->with('error', $message);
        }

        try {
            // Audit trail (optionnel)
            app(\App\Services\AuditLogService::class)->logDelete(
                $objectifStrategique,
                "Suppression de l'objectif stratégique {$objectifStrategique->code}"
            );

            $objectifStrategique->delete();

            $successMessage = 'Objectif stratégique supprimé avec succès.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                ]);
            }

            return redirect()->route('objectifs-strategiques.index')
                ->with('success', $successMessage);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 500);
            }

            return redirect()->route('objectifs-strategiques.index')
                ->with('error', $e->getMessage());
        }
    }
}
