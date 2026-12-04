<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 120);
            $table->string('contact_name', 120);
            $table->string('contact_email');
            $table->string('product_url')->nullable();
            $table->string('tier', 40)->default('teardown');
            $table->text('pitch');
            $table->string('status', 32)->default('requested'); // requested, under_review, scheduled, published, declined
            $table->date('scheduled_for')->nullable();
            $table->foreignId('post_id')->nullable()->constrained('posts')->nullOnDelete();
            $table->text('desk_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('scheduled_for');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sponsors');
    }
};
