<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the form for creating a new activity.
     */
    public function create(Request $request)
    {
        $sousActionId = $request->input('sous_action_id');
        
        if (!$sousActionId) {
            return redirect()->back()->with('error', 'Sous-action non spécifiée');
        }

        // Récupérer la sous-action (vous devrez peut-être ajuster selon votre modèle)
        // Pour l'instant, on passe juste l'ID
        $users = User::all();
        
        // Note: route('activities.manage') n'existe peut-être pas, utiliser une route par défaut
        $redirectTo = $request->input('redirect_to', url()->previous());

        return view('activities.create', compact('sousActionId', 'users', 'redirectTo'));
    }

    /**
     * Store a newly created activity.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sous_action_id' => 'required|exists:sous_actions,id',
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'priorite' => 'required|in:basse,moyenne,haute,critique',
            'owner_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        try {
            $activity = Activity::create([
                'sous_action_id' => $request->sous_action_id,
                'titre' => $request->titre,
                'description' => $request->description,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'duree_estimee' => $request->duree_estimee ?? 1,
                'priorite' => $request->priorite,
                'statut' => 'en_attente',
                'taux_avancement' => 0,
                'owner_id' => $request->owner_id,
                'notes' => $request->notes,
            ]);

            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && Str::startsWith($redirectTo, [url('/'), '/'])) {
                return redirect($redirectTo)->with('success', 'Activité créée avec succès !');
            }

            return redirect()->back()
                ->with('success', 'Activité créée avec succès !');
                
        } catch (\Exception $e) {
            Log::error('Erreur création activité: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified activity.
     */
    public function edit(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);
        $users = User::all();
        
        $redirectTo = $request->input('redirect_to', url()->previous());

        // Pour compatibilité avec l'ancien code AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'activity' => [
                    'id' => $activity->id,
                    'titre' => $activity->titre,
                    'description' => $activity->description,
                    'date_debut' => $activity->date_debut->toISOString(),
                    'date_fin' => $activity->date_fin->toISOString(),
                    'priorite' => $activity->priorite,
                    'statut' => $activity->statut,
                    'taux_avancement' => $activity->taux_avancement,
                    'owner_id' => $activity->owner_id,
                    'notes' => $activity->notes,
                ]
            ]);
        }

        return view('activities.edit', compact('activity', 'users', 'redirectTo'));
    }

    /**
     * Update the specified activity.
     */
    public function update(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'priorite' => 'required|in:basse,moyenne,haute,critique',
            'statut' => 'nullable|in:en_attente,en_cours,termine,bloque',
            'taux_avancement' => 'nullable|numeric|min:0|max:100',
            'owner_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        try {
            $activity->update([
                'titre' => $request->titre,
                'description' => $request->description,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'priorite' => $request->priorite,
                'statut' => $request->statut ?? $activity->statut,
                'taux_avancement' => $request->taux_avancement ?? $activity->taux_avancement,
                'owner_id' => $request->owner_id,
                'notes' => $request->notes,
            ]);

            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && Str::startsWith($redirectTo, [url('/'), '/'])) {
                return redirect($redirectTo)->with('success', 'Activité mise à jour avec succès !');
            }

            return redirect()->route('activities.manage', ['sous_action' => $activity->sous_action_id])
                ->with('success', 'Activité mise à jour avec succès !');
                
        } catch (\Exception $e) {
            Log::error('Erreur mise à jour activité: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified activity.
     */
    public function destroy($id)
    {
        try {
            $activity = Activity::findOrFail($id);
            $sousActionId = $activity->sous_action_id;
            $activity->delete();

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Activité supprimée avec succès'
                ]);
            }

            return redirect()->back()
                ->with('success', 'Activité supprimée avec succès');
                
        } catch (\Exception $e) {
            Log::error('Erreur suppression activité: ' . $e->getMessage());
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}
