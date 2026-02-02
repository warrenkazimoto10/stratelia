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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('email_progression_notifications')->default(true)->after('poste');
            $table->boolean('email_validation_requests')->default(true)->after('email_progression_notifications');
            $table->boolean('email_validation_results')->default(true)->after('email_validation_requests');
            $table->boolean('email_weekly_reporting_reminders')->default(true)->after('email_validation_results');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'email_progression_notifications',
                'email_validation_requests',
                'email_validation_results',
                'email_weekly_reporting_reminders',
            ]);
        });
    }
};

