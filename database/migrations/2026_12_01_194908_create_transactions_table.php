<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('trx_code', 50)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('target_phone', 20);
            $table->decimal('modal_price', 12, 2);
            $table->decimal('agent_price', 12, 2);
            $table->decimal('retail_price', 12, 2)->nullable();
            $table->string('sn')->nullable();
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->text('tgp_raw_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};