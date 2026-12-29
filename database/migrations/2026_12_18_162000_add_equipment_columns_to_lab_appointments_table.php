<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_appointments', function (Blueprint $table) {
            $table->foreignId('equipment_id')
                ->nullable()
                ->after('lab_name')
                ->constrained('equipments')
                ->nullOnDelete();
            $table->unsignedSmallInteger('equipment_quantity')
                ->nullable()
                ->after('equipment_id');
        });
    }

    public function down(): void
    {
        Schema::table('lab_appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('equipment_id');
            $table->dropColumn('equipment_quantity');
        });
    }
};
