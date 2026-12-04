<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->string('cost_per_run', 80)->nullable()->after('compatibility_version');
            $table->string('monthly_cost', 80)->nullable()->after('cost_per_run');
            $table->text('editor_notes')->nullable()->after('setup_guide');
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['cost_per_run', 'monthly_cost', 'editor_notes']);
        });
    }
};
