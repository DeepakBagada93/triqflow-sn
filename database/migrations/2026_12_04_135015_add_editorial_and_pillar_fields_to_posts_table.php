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
        Schema::table('posts', function (Blueprint $table) {
            $table->string('pillar')->default('ai-news')->after('kind');
            $table->string('section')->default('ai-news')->after('pillar');
            $table->json('editorial_checks')->nullable()->after('sources');
            $table->json('attachments')->nullable()->after('editorial_checks');
            $table->timestamp('last_reviewed_at')->nullable()->after('published_at');

            $table->index('pillar');
            $table->index('section');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['pillar']);
            $table->dropIndex(['section']);
            $table->dropColumn([
                'pillar',
                'section',
                'editorial_checks',
                'attachments',
                'last_reviewed_at',
            ]);
        });
    }
};
