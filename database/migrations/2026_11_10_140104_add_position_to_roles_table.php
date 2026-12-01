<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->unsignedInteger('position')->default(0);
        });

        DB::table('roles')->where('name', 'admin')->update(['position' => 1]);
        DB::table('roles')->where('name', 'pekerja')->update(['position' => 2]);
        DB::table('roles')->where('name', 'pengguna')->update(['position' => 3]);
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('position');
        });
    }
};