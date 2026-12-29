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
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. PHY-1001
            $table->string('name_en');
            $table->string('name_ms');
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->integer('total_quantity')->default(1);
            $table->integer('stock_quantity')->default(1);
            $table->boolean('is_available')->default(true);
            $table->enum('status', ['Available', 'Not Available'])->default('Available');
            $table->string('image')->nullable();
            $table->text('spec')->nullable();
            $table->text('usage_instructions')->nullable();
            $table->string('tutorial_link')->nullable();
            $table->string('location')->nullable()->default('Makmal Fizik 1');
            $table->string('reading_time')->default('2 min baca');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
