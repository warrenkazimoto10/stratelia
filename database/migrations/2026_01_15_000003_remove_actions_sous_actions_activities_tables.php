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
        // Supprimer d'abord les tables dépendantes pour respecter les contraintes de clés étrangères
        if (Schema::hasTable('activities')) {
            Schema::drop('activities');
        }

        if (Schema::hasTable('sous_actions')) {
            Schema::drop('sous_actions');
        }

        if (Schema::hasTable('actions')) {
            Schema::drop('actions');
        }
    }

    /**
     * Reverse the migrations.
     *
     * Remarque : on recrée des structures minimales pour revenir en arrière,
     * mais elles peuvent ne pas contenir exactement tous les champs originaux.
     */
    public function down(): void
    {
        if (!Schema::hasTable('actions')) {
            Schema::create('actions', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('libelle');
                $table->decimal('taux_avancement', 5, 2)->default(0);
                $table->unsignedBigInteger('objectif_specifique_id');
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->text('description')->nullable();
                $table->boolean('actif')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sous_actions')) {
            Schema::create('sous_actions', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('libelle');
                $table->decimal('taux_avancement', 5, 2)->default(0);
                $table->unsignedBigInteger('action_id');
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->text('description')->nullable();
                $table->date('date_echeance')->nullable();
                $table->date('date_realisation')->nullable();
                $table->integer('ecart_jours')->nullable();
                $table->enum('statut', ['en_cours', 'termine', 'en_retard'])->default('en_cours');
                $table->boolean('actif')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('activities')) {
            Schema::create('activities', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sous_action_id');
                $table->string('titre');
                $table->text('description')->nullable();
                $table->dateTime('date_debut');
                $table->dateTime('date_fin');
                $table->integer('duree_estimee')->default(1);
                $table->enum('statut', ['en_attente', 'en_cours', 'termine', 'bloque'])->default('en_attente');
                $table->decimal('taux_avancement', 5, 2)->default(0.00);
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->text('notes')->nullable();
                $table->json('tags')->nullable();
                $table->timestamps();
            });
        }
    }
};

