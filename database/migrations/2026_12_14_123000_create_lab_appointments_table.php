<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('coordinator_name');
            $table->string('lab_name');
            $table->date('appointment_date');
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->text('purpose');
            $table->string('status')->default('Menunggu Kelulusan');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_appointments');
    }
};
