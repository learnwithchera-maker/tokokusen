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
        Schema::create('shop_settings', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name', 150);
            $table->string('whatsapp_number', 30);
            $table->text('address')->nullable();
            $table->string('bank_name', 100);
            $table->string('bank_account_number', 60);
            $table->string('bank_account_holder', 150);
            $table->unsignedTinyInteger('default_dp_percentage')->default(50);
            $table->unsignedTinyInteger('normal_lead_days')->default(5);
            $table->unsignedTinyInteger('rush_threshold_days')->default(3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_settings');
    }
};
