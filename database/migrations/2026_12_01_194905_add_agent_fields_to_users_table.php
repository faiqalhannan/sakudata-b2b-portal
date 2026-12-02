<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'agent'])->default('agent')->after('id');
            $table->string('store_name')->nullable()->after('name');
            $table->string('phone', 20)->unique()->after('email');
            $table->string('pin')->nullable()->after('password');
            $table->decimal('balance', 15, 2)->default(0)->after('pin');
            $table->enum('status', ['pending', 'active', 'suspended'])->default('pending')->after('balance');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'store_name', 'phone', 'pin', 'balance', 'status']);
        });
    }
};