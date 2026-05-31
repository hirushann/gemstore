<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Gemstone Media (images + videos) ────────────────────────────────
        Schema::create('gemstone_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gemstone_id')->constrained('gemstones')->cascadeOnDelete();
            $table->enum('type', ['image', 'video'])->default('image')->index();
            $table->string('path', 1000);               // Storage disk path
            $table->string('disk', 50)->default('public'); // local / s3
            $table->string('alt_text')->nullable();
            $table->boolean('is_primary')->default(false)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->unsignedBigInteger('file_size')->nullable();    // bytes
            $table->string('mime_type', 100)->nullable();
            $table->timestamps();

            $table->index(['gemstone_id', 'sort_order']);
        });

        // ── Gemstone Recommendations (many-to-many self-referential) ─────────
        Schema::create('gemstone_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gemstone_id')->constrained('gemstones')->cascadeOnDelete();
            $table->foreignId('recommended_gemstone_id')->constrained('gemstones')->cascadeOnDelete();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Prevent duplicate pairs — use explicit short name for MySQL 64-char limit
            $table->unique(['gemstone_id', 'recommended_gemstone_id'], 'gem_recommendations_unique');
            $table->index('gemstone_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gemstone_recommendations');
        Schema::dropIfExists('gemstone_media');
    }
};
