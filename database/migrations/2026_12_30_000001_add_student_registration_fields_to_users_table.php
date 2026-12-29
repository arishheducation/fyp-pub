<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'matric_no')) {
                $table->string('matric_no', 50)->nullable()->unique()->after('username');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status', 100)->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'faculty')) {
                $table->string('faculty', 150)->nullable()->after('department');
            }
        });

        // Backfill matric_no for existing users without altering existing data
        DB::table('users')
            ->whereNull('matric_no')
            ->whereNotNull('username')
            ->update(['matric_no' => DB::raw('username')]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'faculty')) {
                $table->dropColumn('faculty');
            }
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('users', 'matric_no')) {
                $table->dropUnique(['matric_no']);
                $table->dropColumn('matric_no');
            }
        });
    }
};
