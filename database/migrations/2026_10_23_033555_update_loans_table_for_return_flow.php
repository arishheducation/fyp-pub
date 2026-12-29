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
        if (\Illuminate\Support\Facades\DB::getDriverName() !== 'sqlite') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE loans MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Pending'");
        }

        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'return_condition')) {
                $table->string('return_condition', 100)->nullable()->after('status');
            }
            if (!Schema::hasColumn('loans', 'penalty_points')) {
                $table->integer('penalty_points')->default(0)->after('return_condition');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (Schema::hasColumn('loans', 'penalty_points')) {
                $table->dropColumn('penalty_points');
            }
            if (Schema::hasColumn('loans', 'return_condition')) {
                $table->dropColumn('return_condition');
            }
        });
    }
};
