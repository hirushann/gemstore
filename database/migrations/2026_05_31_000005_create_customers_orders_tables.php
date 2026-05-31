<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Customers (public-facing users, separate from admin users) ────────
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique()->index();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone', 100)->nullable();
            $table->string('whatsapp', 100)->nullable();
            $table->string('company')->nullable();
            $table->string('country', 100)->nullable();
            $table->boolean('is_active')->default(true)->index();
            // OAuth fields — ready for social login
            $table->string('provider')->nullable()->index();
            $table->string('provider_id')->nullable()->index();
            $table->string('provider_token')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // ── Orders ────────────────────────────────────────────────────────────
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Nullable = guest order (customer_id may also be null for manual admin-created orders)
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('order_number', 50)->unique()->index();

            $table->enum('status', [
                'pending_review',
                'confirmed',
                'awaiting_payment',
                'paid',
                'processing',
                'shipped',
                'completed',
                'cancelled',
                'refunded',
            ])->default('pending_review')->index();

            $table->enum('payment_status', [
                'unpaid',
                'partially_paid',
                'paid',
                'refunded',
            ])->default('unpaid')->index();

            $table->string('currency_code', 10)->default('USD');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            $table->string('tracking_number')->nullable();

            // Customer snapshot at order time (denormalised for data integrity)
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 100)->nullable();
            $table->text('shipping_address')->nullable();

            // Notes
            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('created_at');
            $table->index(['status', 'payment_status']);
        });

        // ── Order Items ───────────────────────────────────────────────────────
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            // Nullable — gem may be soft-deleted, snapshot columns preserve the data
            $table->foreignId('gemstone_id')->nullable()->constrained('gemstones')->nullOnDelete();

            // Snapshot columns — immutable record of what was ordered
            $table->string('gemstone_title');
            $table->string('gemstone_sku', 100)->nullable();
            $table->decimal('price_snapshot', 12, 2);
            $table->decimal('carat_weight', 8, 3)->nullable();
            $table->unsignedInteger('quantity')->default(1);

            $table->timestamps();
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customers');
    }
};
