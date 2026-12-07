<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name', 150);
            $table->string('customer_whatsapp', 30);
            $table->string('design_source', 20)->default('template');
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('custom_design_path')->nullable();
            $table->foreignId('wood_type_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('height_cm');
            $table->unsignedInteger('width_cm');
            $table->decimal('area_m2', 8, 2);
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('price_per_m2_snapshot');
            $table->unsignedBigInteger('total_price');
            $table->unsignedBigInteger('dp_amount');
            $table->date('deadline_date');
            $table->boolean('is_rush_order')->default(false);
            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('worker_note', 255)->nullable();
            $table->string('status', 30)->default('menunggu_konfirmasi')->index();
            $table->text('rejection_reason')->nullable();
            $table->string('dp_proof_path')->nullable();
            $table->unsignedBigInteger('dp_paid_amount')->nullable();
            $table->timestamp('dp_uploaded_at')->nullable();
            $table->timestamp('dp_verified_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->boolean('stock_deducted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
