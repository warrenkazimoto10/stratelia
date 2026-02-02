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
        Schema::table('comment_attachments', function (Blueprint $table) {
            // Ajouter le champ file_type s'il n'existe pas déjà
            if (!Schema::hasColumn('comment_attachments', 'file_type')) {
                $table->string('file_type')->nullable()->after('file_extension');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comment_attachments', function (Blueprint $table) {
            // Supprimer le champ file_type
            if (Schema::hasColumn('comment_attachments', 'file_type')) {
                $table->dropColumn('file_type');
            }
        });
    }
};
