<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use Carbon\Carbon;

class ExcelDataSeederV3 extends Seeder
{
    public function run(): void
    {
        // 1. Créer les rôles
        $this->createRoles();
        
        // 2. Créer les utilisateurs
        $this->createUsers();
        
        // 3. Créer la structure hiérarchique (Pilier → OS → OSP)
        $this->createHierarchicalStructure();
        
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
            User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $userData['password'],
                'role_id' => $role->id
            ]);
        }
        
        $this->command->info('✅ Utilisateurs créés');
    }

    private function createHierarchicalStructure()
    {
        // Créer le Pilier P1
        $pilier1 = Pilier::create([
            'code' => 'P1',
            'libelle' => 'Croissance des Activités et du Chiffre d\'Affaires',
            'description' => 'Pilier stratégique pour la croissance des activités',
            'owner_id' => User::where('name', 'Pdt Copil')->first()->id,
            'actif' => true
        ]);

        // Créer l'Objectif Stratégique P1.OS1
        $objectifStrategique1 = ObjectifStrategique::create([
            'code' => 'OS1',
            'libelle' => 'Croissance des Activités et du Chiffre d\'Affaires',
            'description' => 'Objectif stratégique de croissance',
            'pilier_id' => $pilier1->id,
            'owner_id' => User::where('name', 'Pdt Copil')->first()->id,
            'actif' => true
        ]);

        // Créer les Objectifs Spécifiques avec leurs nouveaux champs
        $this->createObjectifsSpecifiques($objectifStrategique1);
        
        // Le taux d'avancement du Pilier et de l'OS sera calculé automatiquement
        // depuis les OSP via les accesseurs getTauxAvancementAttribute()
    }

    private function createObjectifsSpecifiques($objectifStrategique)
    {
        // PIL1: Acquisition SICTA
        // Taux calculé depuis les anciennes actions : ~91% (moyenne des actions A1-A4)
        $pil1 = ObjectifSpecifique::create([
            'code' => 'PIL1',
            'libelle' => 'Acquisition SICTA',
            'description' => 'Acquisition de SICTA',
            'objectif_strategique_id' => $objectifStrategique->id,
            'owner_id' => User::where('name', 'DGAS')->first()->id,
            'taux_avancement' => 91.0, // Moyenne des actions A1-A4
            'date_echeance' => '2025-12-31',
            'date_realisation' => null, // Pas encore à 100%
            'actif' => true
        ]);

        // PIL2: Ouverture de nouvelles stations
        // Taux calculé depuis les anciennes actions : ~47% (moyenne des actions A1-A3)
        $pil2 = ObjectifSpecifique::create([
            'code' => 'PIL2',
            'libelle' => 'Ouverture de nouvelles stations pour couverture optimale du territoire',
            'description' => 'Ouverture de nouvelles stations',
            'objectif_strategique_id' => $objectifStrategique->id,
            'owner_id' => User::where('name', 'DGAO')->first()->id,
            'taux_avancement' => 47.0, // Moyenne des actions A1-A3
            'date_echeance' => '2025-06-30',
            'date_realisation' => null,
            'actif' => true
        ]);

        // PIL3: Augmenter le taux de pénétration
        // Taux calculé depuis les anciennes actions : ~32% (moyenne des actions A1-A3)
        $pil3 = ObjectifSpecifique::create([
            'code' => 'PIL3',
            'libelle' => 'Augmenter le taux de pénétration du marché vers les véhicules réfractaires',
            'description' => 'Augmentation du taux de pénétration',
            'objectif_strategique_id' => $objectifStrategique->id,
            'owner_id' => User::where('name', 'DGAO')->first()->id,
            'taux_avancement' => 32.0, // Moyenne des actions A1-A3
            'date_echeance' => '2025-06-30',
            'date_realisation' => null,
            'actif' => true
        ]);

        // PIL4: Identifier de nouvelles activités
        // Taux calculé depuis les anciennes actions : ~13% (moyenne des actions A1-A4)
        $pil4 = ObjectifSpecifique::create([
            'code' => 'PIL4',
            'libelle' => 'Identifier de nouvelles activités pour diversification',
            'description' => 'Identification de nouvelles activités',
            'objectif_strategique_id' => $objectifStrategique->id,
            'owner_id' => User::where('name', 'DGAO')->first()->id,
            'taux_avancement' => 12.5, // Moyenne des actions A1-A4
            'date_echeance' => '2025-06-30',
            'date_realisation' => null,
            'actif' => true
        ]);

        $this->command->info('✅ Objectifs Spécifiques créés avec progression et dates');
    }
}
