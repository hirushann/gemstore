<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gemstones', function (Blueprint $table) {
            $table->id();

            // ── Core relationships ────────────────────────────────────────
            $table->foreignId('category_id')->constrained('gemstone_categories')->restrictOnDelete();
            $table->foreignId('shape_id')->nullable()->constrained('shapes')->nullOnDelete();
            $table->foreignId('basic_color_id')->nullable()->constrained('basic_colors')->nullOnDelete();
            $table->foreignId('trade_color_id')->nullable()->constrained('trade_colors')->nullOnDelete();
            $table->foreignId('origin_id')->nullable()->constrained('origins')->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->foreignId('treatment_id')->nullable()->constrained('treatments')->nullOnDelete();
            $table->foreignId('certificate_id')->nullable()->constrained('certificates')->nullOnDelete();
            $table->foreignId('clarity_id')->nullable()->constrained('clarities')->nullOnDelete();
            $table->foreignId('cut_grade_id')->nullable()->constrained('cut_grades')->nullOnDelete();
            $table->foreignId('selection_type_id')->nullable()->constrained('selection_types')->nullOnDelete();

            // ── Identity ──────────────────────────────────────────────────
            $table->string('title');
            $table->string('slug')->unique()->index();
            $table->string('sku', 100)->nullable()->unique()->index();

            // ── Content ───────────────────────────────────────────────────
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->text('gemologist_notes')->nullable();

            // ── Status flags ──────────────────────────────────────────────
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft')->index();
            $table->enum('availability', ['available', 'reserved', 'sold'])->default('available')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_new_arrival')->default(false)->index();
            $table->boolean('is_investment_stone')->default(false);

            // ── Pricing (base currency: USD) ──────────────────────────────
            $table->decimal('price', 12, 2)->nullable()->index();
            $table->decimal('carat_weight', 8, 3)->nullable();
            $table->decimal('price_per_carat', 12, 2)->nullable();   // auto-calculated on save

            // ── Physical details ──────────────────────────────────────────
            $table->string('dimensions', 100)->nullable();            // e.g. "8.50 x 6.20 x 4.10 mm"
            $table->string('certificate_number', 100)->nullable();

            // ── SEO ───────────────────────────────────────────────────────
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_image')->nullable();

            // ── Display order ─────────────────────────────────────────────
            $table->integer('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // ── Composite indexes for common filter queries ────────────────
            $table->index(['status', 'availability']);
            $table->index(['category_id', 'status']);
            $table->index(['is_featured', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gemstones');
    }
};
