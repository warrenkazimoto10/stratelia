<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Créer le nouveau rôle 'owner'
        DB::table('roles')->insertOrIgnore([
            'nom' => 'owner',
            'libelle' => 'Owner',
            'description' => 'Utilisateur standard avec permissions de propriétaire',
            'permissions' => json_encode(['view_own_levels', 'create_objectif_specifique', 'update_own_osp']),
            'actif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Récupérer les IDs des rôles
        $adminGeneralRole = DB::table('roles')->where('nom', 'admin_general')->first();
        $ownerRole = DB::table('roles')->where('nom', 'owner')->first();
        
        if (!$ownerRole) {
            return; // Si le rôle owner n'a pas été créé, arrêter
        }

        // 3. Liste des anciens rôles owner à migrer
        $oldOwnerRoles = ['owner_pil', 'owner_os', 'owner_osp', 'owner_action'];
        
        // 4. Récupérer les IDs des anciens rôles
        $oldOwnerRoleIds = DB::table('roles')
            ->whereIn('nom', $oldOwnerRoles)
            ->pluck('id')
            ->toArray();

        // 5. Migrer tous les utilisateurs avec les anciens rôles owner → nouveau rôle owner
        if (!empty($oldOwnerRoleIds) && $ownerRole) {
            DB::table('users')
                ->whereIn('role_id', $oldOwnerRoleIds)
                ->update(['role_id' => $ownerRole->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Ne rien faire - garder les anciens rôles en base pour rétrocompatibilité
        // Les utilisateurs avec le rôle 'owner' garderont ce rôle même après rollback
    }
};
