<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite tidak mendukung modify enum langsung, jadi kita ubah ke string
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_temp')->default('kasir');
        });

        DB::statement('UPDATE users SET role_temp = role');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_temp', 'role');
        });
    }

    public function down(): void
    {
        //
    }
};