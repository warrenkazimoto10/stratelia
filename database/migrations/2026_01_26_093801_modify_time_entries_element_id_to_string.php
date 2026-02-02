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
        Schema::table('time_entries', function (Blueprint $table) {
            // Modifier element_id pour accepter des strings (pour "autre" type)
            $table->string('element_id')->nullable()->change();
        });
        
        // Modifier element_type enum pour inclure "autre"
        DB::statement("ALTER TABLE time_entries MODIFY COLUMN element_type ENUM('pilier', 'objectif_strategique', 'objectif_specifique', 'autre') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('time_entries', function (Blueprint $table) {
            // Revenir à unsignedBigInteger
            $table->unsignedBigInteger('element_id')->nullable()->change();
        });
        
        // Revenir à l'enum original
        DB::statement("ALTER TABLE time_entries MODIFY COLUMN element_type ENUM('pilier', 'objectif_strategique', 'objectif_specifique') NULL");
    }
};
