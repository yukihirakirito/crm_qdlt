<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // MySQL only allows change() if doctrine/dbal is installed. If not present, fall back to raw statement.
        try {
            Schema::table('user', function (Blueprint $table) {
                $table->string('grade_create')->nullable()->change();
            });
        } catch (\Throwable $e) {
            DB::statement("ALTER TABLE `user` MODIFY `grade_create` VARCHAR(255) NULL");
        }
    }

    public function down(): void
    {
        try {
            Schema::table('user', function (Blueprint $table) {
                $table->string('grade_create')->nullable(false)->change();
            });
        } catch (\Throwable $e) {
            DB::statement("ALTER TABLE `user` MODIFY `grade_create` VARCHAR(255) NOT NULL");
        }
    }
};

