<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('editorial_kicker')->nullable()->comment('e.g. VERIFIED WORKFLOW, EDITOR\'S PICK');
            $table->string('tagline')->nullable();
            $table->longText('description')->nullable()->comment('Markdown');
            $table->longText('setup_guide')->nullable()->comment('Markdown');
            $table->enum('listing_type', ['paid_product', 'free_directory', 'freemium'])->default('free_directory');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->decimal('compare_at_price', 10, 2)->nullable();
            $table->string('currency', 3)->default('INR');
            $table->json('tech_stack')->nullable()->comment('["n8n","Groq","Supabase","MCP"]');
            $table->string('compatibility_version')->nullable()->comment('e.g. n8n v1.70+ / Claude Code');
            $table->string('file_path')->nullable()->comment('Private storage path');
            $table->unsignedInteger('file_size_kb')->nullable();
            $table->string('external_url')->nullable();
            $table->string('demo_video_url')->nullable();
            $table->json('preview_images')->nullable();
            $table->unsignedInteger('upvotes_count')->default(0);
            $table->unsignedInteger('downloads_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('featured_until')->nullable();
            $table->enum('status', ['draft', 'pending_review', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->index('slug');
            $table->index('status');
            $table->index('listing_type');
            $table->index('is_featured');
            $table->index('upvotes_count');
            $table->index(['user_id', 'status']);
            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
