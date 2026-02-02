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
        Schema::table('comments', function (Blueprint $table) {
            // Ajouter les colonnes pour la relation polymorphique
            $table->string('commentable_type')->after('user_id');
            $table->unsignedBigInteger('commentable_id')->after('commentable_type');
            
            // Supprimer l'ancienne colonne action_id
            $table->dropForeign(['action_id']);
            $table->dropColumn('action_id');
            
            // Ajouter les index pour la relation polymorphique
            $table->index(['commentable_type', 'commentable_id']);
            $table->index(['commentable_type', 'commentable_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // Restaurer l'ancienne structure
            $table->foreignId('action_id')->constrained()->onDelete('cascade');
            
            // Supprimer les colonnes polymorphiques
            $table->dropIndex(['commentable_type', 'commentable_id']);
            $table->dropIndex(['commentable_type', 'commentable_id', 'created_at']);
            $table->dropColumn(['commentable_type', 'commentable_id']);
        });
    }
};