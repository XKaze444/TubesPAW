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
            $table->string('icon')->nullable()->after('description');
        });

        // Isi icon untuk role yang sudah ada
        DB::table('roles')->where('name', 'admin')->update(['icon' => 'settings.svg']);
        DB::table('roles')->where('name', 'pekerja')->update(['icon' => 'tools.svg']);
        DB::table('roles')->where('name', 'pengguna')->update(['icon' => 'profile.svg']);
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};