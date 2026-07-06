<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengecekan dilakukan DI LUAR Schema::table
        if (!Schema::hasColumn('tasks', 'points')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->integer('points')->default(0)->after('title');
            });
        }
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('points');
        });
    }
};