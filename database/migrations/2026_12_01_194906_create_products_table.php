<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operator_id')->constrained('operators')->cascadeOnDelete();
            $table->string('tgp_code', 50)->unique();
            $table->string('name');
            $table->enum('category', ['bundling', 'kuota_harian', 'pulsa_reguler'])->default('bundling');
            $table->text('description')->nullable();
            $table->decimal('modal_price', 12, 2);
            $table->decimal('margin', 12, 2)->default(500);
            $table->decimal('selling_price', 12, 2);
            $table->decimal('suggested_retail_price', 12, 2)->nullable();
            $table->boolean('is_hot')->default(false);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};