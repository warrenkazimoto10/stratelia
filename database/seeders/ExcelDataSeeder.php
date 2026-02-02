<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;

/**
 * Seeder V3 - Structure simplifiée : Pilier → OS → OSP
 * 
 * ⚠️ Ce seeder a été adapté pour la nouvelle hiérarchie V3.
 * Les Actions et Sous Actions ont été supprimées.
 * La progression est maintenant gérée directement au niveau OSP.
 */
class ExcelDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer les rôles
        $this->createRoles();
        
        // 2. Créer les utilisateurs
        $this->createUsers();
        
    
        
        $this->command->info('✅ Données Excel V3 importées avec succès !');
        $this->command->info('📊 Structure : Pilier → Objectif Stratégique → Objectif Spécifique');
    }

    private function createRoles()
    {
        Role::createDefaultRoles();
        $this->command->info('✅ Rôles créés');
    }

    private function createUsers()
    {
        $users = [
            [
                'name' => 'Pdt Copil',
                'email' => 'pdt.copil@entreprise.com',
                'password' => bcrypt('password123'),
                'role_nom' => 'admin_general'
            ],
            [
                'name' => 'DGAS',
                'email' => 'dgas@entreprise.com',
                'password' => bcrypt('password123'),
                'role_nom' => 'owner_os'
            ],
            [
                'name' => 'DGAO',
                'email' => 'dgao@entreprise.com',
                'password' => bcrypt('password123'),
                'role_nom' => 'owner_os'
            ],
            [
                'name' => 'DG MACI',
                'email' => 'dg.maci@entreprise.com',
                'password' => bcrypt('password123'),
                'role_nom' => 'owner_pil'
            ],
            [
                'name' => 'DG SICTA',
                'email' => 'dg.sicta@entreprise.com',
                'password' => bcrypt('password123'),
                'role_nom' => 'owner_pil'
            ],
            [
                'name' => 'DG MAGUI',
                'email' => 'dg.magui@entreprise.com',
                'password' => bcrypt('password123'),
                'role_nom' => 'owner_pil'
            ]
        ];

        foreach ($users as $userData) {
            $role = Role::where('nom', $userData['role_nom'])->first();

            // Sécuriser au cas où le rôle n'existe pas
            if (!$role) {
                if (method_exists($this, 'command') && $this->command) {
                    $this->command->warn("⚠️ Rôle {$userData['role_nom']} introuvable, utilisateur {$userData['email']} ignoré.");
                }
                continue;
            }

            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                    'role_id' => $role->id,
                ]
            );
        }
        
        $this->command->info('✅ Utilisateurs créés');
    }

  
}
