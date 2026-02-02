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
        // Cette migration supprimait taux_avancement, mais il a été décidé de le garder.
        // On laisse vide pour éviter de casser les migrations suivantes qui s'appuient dessus.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 
    }
};
