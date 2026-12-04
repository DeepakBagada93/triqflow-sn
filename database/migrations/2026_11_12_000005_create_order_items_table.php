<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('listing_id')->constrained()->restrictOnDelete();
            $table->decimal('price_paid', 10, 2);
            $table->uuid('license_key')->unique()->comment('Auto-generated UUID per purchase');
            $table->unsignedSmallInteger('download_count')->default(0);
            $table->unsignedSmallInteger('max_downloads')->default(10);
            $table->timestamps();

            $table->index('order_id');
            $table->index('listing_id');
            $table->index('license_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
