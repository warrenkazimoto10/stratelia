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
        Schema::table('objectif_specifiques', function (Blueprint $table) {
            // La colonne taux_avancement existe déjà dans la migration d'origine.
            // On ajoute uniquement les champs d'échéance si absents.
            if (!Schema::hasColumn('objectif_specifiques', 'date_echeance')) {
                $table->date('date_echeance')->nullable()->after('taux_avancement');
            }

            if (!Schema::hasColumn('objectif_specifiques', 'date_realisation')) {
                $table->date('date_realisation')->nullable()->after('date_echeance');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objectif_specifiques', function (Blueprint $table) {
            if (Schema::hasColumn('objectif_specifiques', 'date_echeance')) {
                $table->dropColumn('date_echeance');
            }

            if (Schema::hasColumn('objectif_specifiques', 'date_realisation')) {
                $table->dropColumn('date_realisation');
            }
        });
    }
};

