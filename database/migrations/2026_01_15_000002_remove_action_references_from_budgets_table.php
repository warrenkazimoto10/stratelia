<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            if (Schema::hasColumn('budgets', 'action_id')) {
                // Supprimer les contraintes et index liés à action_id
                try {
                    $table->dropForeign(['action_id']);
                } catch (\Throwable $e) {
                    // Ignorer si la contrainte n'existe déjà plus
                }

                try {
                    $table->dropIndex(['action_id', 'annee_budgetaire']);
                } catch (\Throwable $e) {
                    // Ignorer si l'index n'existe déjà plus
                }

                $table->dropColumn('action_id');
            }

            if (Schema::hasColumn('budgets', 'sous_action_id')) {
                // Supprimer les contraintes et index liés à sous_action_id
                try {
                    $table->dropForeign(['sous_action_id']);
                } catch (\Throwable $e) {
                    // Ignorer si la contrainte n'existe déjà plus
                }

                try {
                    $table->dropIndex(['sous_action_id', 'annee_budgetaire']);
                } catch (\Throwable $e) {
                    // Ignorer si l'index n'existe déjà plus
                }

                $table->dropColumn('sous_action_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            if (!Schema::hasColumn('budgets', 'action_id')) {
                $table->unsignedBigInteger('action_id')->nullable()->after('objectif_specifique_id');
                $table->index(['action_id', 'annee_budgetaire']);
                $table->foreign('action_id')->references('id')->on('actions')->onDelete('cascade');
            }

            if (!Schema::hasColumn('budgets', 'sous_action_id')) {
                $table->unsignedBigInteger('sous_action_id')->nullable()->after('action_id');
                $table->index(['sous_action_id', 'annee_budgetaire']);
                $table->foreign('sous_action_id')->references('id')->on('sous_actions')->onDelete('cascade');
            }
        });
    }
};

