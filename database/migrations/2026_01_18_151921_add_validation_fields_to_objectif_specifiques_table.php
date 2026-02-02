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
            $table->enum('statut_validation', [
                'aucune',              // Pas de validation en cours
                'en_attente',          // En attente de validation (99%)
                'valide',              // Validé et passé à 100%
                'refuse'               // Validation refusée
            ])->default('aucune')->after('taux_avancement');
            
            // Stocker l'ancienne valeur avant la demande de validation à 100%
            $table->decimal('taux_avancement_avant_validation', 5, 2)->nullable()->after('statut_validation');
            
            $table->timestamp('date_validation_100')->nullable()->after('date_realisation');
            $table->unsignedBigInteger('valide_par')->nullable()->after('date_validation_100');
            $table->foreign('valide_par')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objectif_specifiques', function (Blueprint $table) {
            $table->dropForeign(['valide_par']);
            $table->dropColumn([
                'statut_validation',
                'taux_avancement_avant_validation',
                'date_validation_100',
                'valide_par'
            ]);
        });
    }
};
