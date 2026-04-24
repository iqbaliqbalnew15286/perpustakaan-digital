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
            // Drop the old enum and create new one with 'rejected' status
            $table->enum('status', ['pending', 'borrowed', 'returned', 'overdue', 'rejected'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Revert to original enum
            $table->enum('status', ['pending', 'borrowed', 'returned', 'overdue'])->default('pending')->change();
        });
    }
};

