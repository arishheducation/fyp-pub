<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_inspections', function (Blueprint $table) {
            $table->id();
            $table->string('document_code', 30)->default('JF/MB-10');
            $table->string('equipment_name');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('location')->nullable();
            $table->json('check_columns');
            $table->json('items');
            $table->string('inspector_name')->default('NOOR MAZLAN BIN MOHAMED');
            $table->string('inspector_title')->default('PENOLONG PEGAWAI SAINS');
            $table->string('inspected_date', 30)->nullable();
            $table->string('verifier_name')->nullable();
            $table->string('verifier_title')->nullable();
            $table->string('verified_date', 30)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_inspections');
    }
};
