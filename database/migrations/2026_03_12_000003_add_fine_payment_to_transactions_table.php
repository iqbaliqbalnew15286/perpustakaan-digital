<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->text('fine_payment_proof')->nullable()->after('fine_amount');
            $table->enum('fine_status', ['unpaid', 'paid', 'pending'])->default('unpaid')->after('fine_payment_proof');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['fine_payment_proof', 'fine_status']);
        });
    }
};

