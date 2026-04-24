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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->year('publication_year')->nullable();
            $table->string('isbn')->unique()->nullable();
            $table->text('description')->nullable();
            $table->string('cover')->nullable();
            $table->string('rack_location')->nullable();
            $table->integer('stock')->default(1);
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->integer('max_borrow_days')->default(7); // Admin can set this per book
            $table->decimal('fine_per_day', 10, 2)->default(5000); // Fine per day (Admin can set)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

