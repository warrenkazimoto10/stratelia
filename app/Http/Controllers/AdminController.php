<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdminGeneral()) {
                abort(403, 'Accès réservé aux administrateurs généraux');
            }
            return $next($request);
        });
    }

    /**
     * Afficher la liste des utilisateurs
     */
    public function users()
    {
        $users = User::with('role')
            ->orderBy('name')
            ->paginate(20);
        
        $roles = Role::orderBy('nom')->get();
        
        return view('admin.users', compact('users', 'roles'));
    }

    /**
     * Afficher le formulaire de création d'un utilisateur
     */
    public function createUser()
    {
        $roles = Role::whereIn('nom', ['admin_general', 'owner'])->orderBy('nom')->get();
        return view('admin.create-user', compact('roles'));
    }

    /**
     * Enregistrer un nouvel utilisateur
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'poste' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'role_id.required' => 'Le rôle est obligatoire.',
            'role_id.exists' => 'Le rôle sélectionné n\'existe pas.',
            'poste.max' => 'Le poste ne peut pas dépasser 255 caractères.',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $request->role_id,
                'poste' => $request->poste,
            ]);

            return redirect()->route('admin.users')
                ->with('success', 'Utilisateur créé avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher les détails d'un utilisateur
     */
    public function showUser(User $user)
    {
        $user->load(['role', 'piliers', 'objectifsStrategiques', 'objectifsSpecifiques']);
        
        return view('admin.user-details', compact('user'));
    }

    /**
     * Afficher le formulaire d'édition d'un utilisateur
     */
    public function editUser(User $user)
    {
        $roles = Role::whereIn('nom', ['admin_general', 'owner'])->orderBy('nom')->get();
        
        return view('admin.edit-user', compact('user', 'roles'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'poste' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'role_id.required' => 'Le rôle est obligatoire.',
            'role_id.exists' => 'Le rôle sélectionné n\'existe pas.',
            'poste.max' => 'Le poste ne peut pas dépasser 255 caractères.',
        ]);

        try {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'poste' => $request->poste,
            ]);

            return redirect()->route('admin.users')
                ->with('success', 'Utilisateur mis à jour avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser(Request $request, User $user)
    {
        // Empêcher la suppression de soi-même
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Vérifier s'il y a des éléments liés
        if ($user->piliers()->count() > 0 || 
            $user->objectifsStrategiques()->count() > 0 ||
            $user->objectifsSpecifiques()->count() > 0 ||
            $user->reportings()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer cet utilisateur car il a des éléments associés.');
        }

        try {
            $user->delete();
            
            return redirect()->route('admin.users')
                ->with('success', 'Utilisateur supprimé avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Activer/Désactiver un utilisateur (fonctionnalité désactivée - champ is_active non disponible)
     */
    public function toggleUserStatus(User $user)
    {
        // Fonctionnalité désactivée - le champ is_active n'existe pas dans la table users
        return redirect()->back()
            ->with('info', 'La fonctionnalité d\'activation/désactivation n\'est pas disponible.');
    }
}

