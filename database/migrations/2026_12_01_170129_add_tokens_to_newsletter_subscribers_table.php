<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->string('status', 24)->default('pending')->after('source');
            $table->string('confirm_token', 64)->nullable()->unique()->after('status');
            $table->string('unsubscribe_token', 64)->nullable()->unique()->after('confirm_token');
            $table->timestamp('confirmed_at')->nullable()->after('unsubscribe_token');
            $table->timestamp('unsubscribed_at')->nullable()->after('confirmed_at');

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn([
                'status',
                'confirm_token',
                'unsubscribe_token',
                'confirmed_at',
                'unsubscribed_at',
            ]);
        });
    }
};
