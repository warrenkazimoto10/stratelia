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
        // Table piliers
        // owner_id est déjà indexé via foreign key
        // code est déjà indexé via unique constraint
        
        // Table objectif_strategiques
        // pilier_id est déjà indexé via foreign key
        // owner_id est déjà indexé via foreign key
        // code est déjà indexé via unique constraint
        
        // Table objectif_specifiques
        // objectif_strategique_id est déjà indexé via foreign key
        // owner_id est déjà indexé via foreign key
        // code est déjà indexé via unique constraint
        // Ajouter index sur taux_avancement, date_echeance, date_realisation
        $this->addIndexIfNotExists('objectif_specifiques', 'objectif_specifiques_taux_avancement_index', 'taux_avancement');
        $this->addIndexIfNotExists('objectif_specifiques', 'objectif_specifiques_date_echeance_index', 'date_echeance');
        $this->addIndexIfNotExists('objectif_specifiques', 'objectif_specifiques_date_realisation_index', 'date_realisation');
        
        // Index composite pour filtrage fréquent
        $this->addCompositeIndexIfNotExists('objectif_specifiques', 'objectif_specifiques_owner_taux_index', ['owner_id', 'taux_avancement']);
        $this->addCompositeIndexIfNotExists('objectif_specifiques', 'objectif_specifiques_echeance_index', ['date_echeance', 'taux_avancement']);
        
        // Table reportings
        // user_id, annee, numero_semaine sont déjà indexés
        // element_type, element_id sont déjà indexés
        // Ajouter index sur created_at pour tri chronologique
        $this->addIndexIfNotExists('reportings', 'reportings_created_at_index', 'created_at');
        $this->addCompositeIndexIfNotExists('reportings', 'reportings_user_created_index', ['user_id', 'created_at']);
        
        // Table comments
        // commentable_type, commentable_id sont déjà indexés
        // Ajouter index sur user_id pour filtrage par auteur
        $this->addIndexIfNotExists('comments', 'comments_user_id_index', 'user_id');
        $this->addCompositeIndexIfNotExists('comments', 'comments_user_created_index', ['user_id', 'created_at']);
        
        // Table objectif_strategiques - index composite pour filtrage fréquent
        $this->addCompositeIndexIfNotExists('objectif_strategiques', 'objectif_strategiques_pilier_owner_index', ['pilier_id', 'owner_id']);
        
        // Table piliers - index composite pour filtrage fréquent
        $this->addCompositeIndexIfNotExists('piliers', 'piliers_owner_actif_index', ['owner_id', 'actif']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer les index ajoutés
        Schema::table('objectif_specifiques', function (Blueprint $table) {
            $table->dropIndex('objectif_specifiques_taux_avancement_index');
            $table->dropIndex('objectif_specifiques_date_echeance_index');
            $table->dropIndex('objectif_specifiques_date_realisation_index');
            $table->dropIndex('objectif_specifiques_owner_taux_index');
            $table->dropIndex('objectif_specifiques_echeance_index');
        });
        
        Schema::table('reportings', function (Blueprint $table) {
            $table->dropIndex('reportings_created_at_index');
            $table->dropIndex('reportings_user_created_index');
        });
        
        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex('comments_user_id_index');
            $table->dropIndex('comments_user_created_index');
        });
        
        Schema::table('objectif_strategiques', function (Blueprint $table) {
            $table->dropIndex('objectif_strategiques_pilier_owner_index');
        });
        
        Schema::table('piliers', function (Blueprint $table) {
            $table->dropIndex('piliers_owner_actif_index');
        });
    }
    
    /**
     * Ajouter un index simple s'il n'existe pas déjà
     */
    private function addIndexIfNotExists(string $table, string $indexName, string $column): void
    {
        $indexes = $this->getTableIndexes($table);
        
        if (!in_array($indexName, $indexes)) {
            Schema::table($table, function (Blueprint $table) use ($column, $indexName) {
                $table->index($column, $indexName);
            });
        }
    }
    
    /**
     * Ajouter un index composite s'il n'existe pas déjà
     */
    private function addCompositeIndexIfNotExists(string $table, string $indexName, array $columns): void
    {
        $indexes = $this->getTableIndexes($table);
        
        if (!in_array($indexName, $indexes)) {
            Schema::table($table, function (Blueprint $table) use ($columns, $indexName) {
                $table->index($columns, $indexName);
            });
        }
    }
    
    /**
     * Récupérer la liste des index d'une table
     */
    private function getTableIndexes(string $table): array
    {
        $connection = DB::connection()->getDriverName();
        
        if ($connection === 'mysql') {
            $indexes = DB::select("SHOW INDEX FROM `{$table}`");
            return array_unique(array_column($indexes, 'Key_name'));
        } elseif ($connection === 'pgsql') {
            $indexes = DB::select("SELECT indexname FROM pg_indexes WHERE tablename = ?", [$table]);
            return array_column($indexes, 'indexname');
        } else {
            // Pour SQLite ou autres, on essaie quand même
            try {
                $indexes = DB::select("PRAGMA index_list(`{$table}`)");
                return array_column($indexes, 'name');
            } catch (\Exception $e) {
                // Si ça échoue, on retourne un tableau vide (on créera l'index)
                return [];
            }
        }
    }
};
