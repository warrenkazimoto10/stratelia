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
            // Vérifier si les colonnes n'existent pas déjà
            if (!Schema::hasColumn('comment_attachments', 'comment_id')) {
                $table->foreignId('comment_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('comment_attachments', 'filename')) {
                $table->string('filename');
            }
            if (!Schema::hasColumn('comment_attachments', 'original_filename')) {
                $table->string('original_filename');
            }
            if (!Schema::hasColumn('comment_attachments', 'file_path')) {
                $table->string('file_path');
            }
            if (!Schema::hasColumn('comment_attachments', 'mime_type')) {
                $table->string('mime_type');
            }
            if (!Schema::hasColumn('comment_attachments', 'file_size')) {
                $table->unsignedBigInteger('file_size');
            }
            if (!Schema::hasColumn('comment_attachments', 'file_extension')) {
                $table->string('file_extension');
            }
            
            // Index pour optimiser les requêtes
            if (!Schema::hasIndex('comment_attachments', 'comment_attachments_comment_id_index')) {
                $table->index('comment_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comment_attachments', function (Blueprint $table) {
            $table->dropForeign(['comment_id']);
            $table->dropIndex(['comment_id']);
            $table->dropColumn([
                'comment_id',
                'filename',
                'original_filename',
                'file_path',
                'mime_type',
                'file_size',
                'file_extension'
            ]);
        });
    }
};