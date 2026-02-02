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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            
            // Utilisateur qui a effectué l'action
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Type d'action (create, update, delete, login, logout, etc.)
            $table->string('action', 50)->index();
            
            // Modèle concerné (polymorphique)
            $table->string('model_type')->nullable()->index();
            $table->unsignedBigInteger('model_id')->nullable()->index();
            
            // Valeurs avant et après modification (JSON)
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            
            // Informations de la requête
            $table->string('ip_address', 45)->nullable()->index();
            $table->text('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->string('method', 10)->nullable(); // GET, POST, PUT, DELETE, etc.
            
            // Message de description
            $table->text('description')->nullable();
            
            // Métadonnées supplémentaires (JSON)
            $table->json('metadata')->nullable();
            
            // Timestamps (created_at + updated_at)
            $table->timestamps();
            
            // Index composite pour recherche rapide
            $table->index(['model_type', 'model_id', 'created_at']);
            $table->index(['user_id', 'action', 'created_at']);
            $table->index(['action', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
