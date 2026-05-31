<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── CMS Pages ────────────────────────────────────────────────────────
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique()->index();
            $table->longText('content')->nullable();          // HTML / rich text
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft')->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        // ── Currencies ────────────────────────────────────────────────────────
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique()->index();     // USD, EUR, GBP, AED, CHF
            $table->string('name', 100);
            $table->string('symbol', 10);                     // $, €, £
            $table->decimal('exchange_rate', 12, 6)->default(1.000000);  // relative to USD
            $table->boolean('is_default')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // ── Settings (key-value store for site configuration) ─────────────────
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->index();
            $table->longText('value')->nullable();
            $table->enum('type', ['text', 'textarea', 'image', 'boolean', 'json', 'number'])
                  ->default('text');
            $table->string('group', 100)->default('general')->index(); // general, seo, contact, social, policy
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('cms_pages');
    }
};
