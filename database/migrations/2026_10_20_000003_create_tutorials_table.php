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
        Schema::create('tutorials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->nullable()->constrained('equipments')->nullOnDelete();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description');
            $table->json('content_main_function')->nullable();
            $table->json('content_specifications')->nullable();
            $table->json('content_usage')->nullable();
            $table->string('image')->nullable();
            $table->string('read_duration')->default('2 min baca');
            $table->enum('difficulty_level', ['Asas', 'Sederhana', 'Maju'])->default('Asas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutorials');
    }
};
