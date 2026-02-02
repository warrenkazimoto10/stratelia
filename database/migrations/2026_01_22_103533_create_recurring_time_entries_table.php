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
        Schema::create('recurring_time_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('time_entry_id')->constrained('time_entries')->onDelete('cascade');
            $table->date('generated_date')->index();
            $table->enum('status', ['pending', 'completed', 'skipped'])->default('pending');
            $table->timestamps();

            // Index pour optimiser les requêtes
            $table->index('time_entry_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recurring_time_entries');
    }
};
