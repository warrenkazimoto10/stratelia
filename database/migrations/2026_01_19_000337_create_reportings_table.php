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
        Schema::create('reportings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['global', 'element'])->default('global');
            
            // Pour type 'element'
            $table->string('element_type')->nullable(); // pilier, objectif_strategique, objectif_specifique
            $table->unsignedBigInteger('element_id')->nullable();
            
            // Période couverte
            $table->date('semaine_start'); // Lundi de la semaine
            $table->date('semaine_end'); // Dimanche de la semaine
            $table->year('annee');
            $table->tinyInteger('numero_semaine'); // Numéro de semaine ISO (1-53)
            
            // Contenu
            $table->longText('activites_realisees')->nullable(); // Section activités
            $table->longText('difficultes')->nullable(); // Section difficultés
            $table->longText('commentaires')->nullable(); // Section commentaires
            
            // Statut
            $table->enum('statut', ['brouillon', 'soumis'])->default('brouillon');
            $table->timestamp('soumis_at')->nullable();
            
            // Métadonnées
            $table->timestamps();
            $table->softDeletes(); // Pour archivage
            
            // Index
            $table->index(['user_id', 'annee', 'numero_semaine']);
            $table->index(['element_type', 'element_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportings');
    }
};
