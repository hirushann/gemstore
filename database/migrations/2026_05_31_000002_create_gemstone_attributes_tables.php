<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Shapes ──────────────────────────────────────────────────────────
        Schema::create('shapes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->string('icon')->nullable();        // SVG path or URL
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Basic Colors ─────────────────────────────────────────────────────
        Schema::create('basic_colors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('hex_code', 7)->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Trade Colors (e.g., Pigeon Blood, Royal Blue) ────────────────────
        Schema::create('trade_colors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->foreignId('basic_color_id')->nullable()->constrained('basic_colors')->nullOnDelete();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Origins (Country of origin) ──────────────────────────────────────
        Schema::create('origins', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('country_code', 10)->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Locations (Current physical location) ────────────────────────────
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Treatments (e.g., No Heat, Heat Treated, Beryllium) ─────────────
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('short_code', 20)->nullable();   // NH, H, BE etc.
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Certificates / Labs (GRS, AGL, GIA, Gübelin, etc.) ──────────────
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('full_name')->nullable();
            $table->string('website_url')->nullable();
            $table->string('logo')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Clarities ────────────────────────────────────────────────────────
        Schema::create('clarities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('short_code', 20)->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Cut Grades ───────────────────────────────────────────────────────
        Schema::create('cut_grades', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Selection Types (Solitaire, Pair, Lot, Parcel, etc.) ────────────
        Schema::create('selection_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('selection_types');
        Schema::dropIfExists('cut_grades');
        Schema::dropIfExists('clarities');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('treatments');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('origins');
        Schema::dropIfExists('trade_colors');
        Schema::dropIfExists('basic_colors');
        Schema::dropIfExists('shapes');
    }
};
