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
            $table->string('color', 7)->nullable()->after('icon');
        });

        DB::table('roles')->where('name', 'admin')->update(['color' => '#fbf0cf']);
        DB::table('roles')->where('name', 'pekerja')->update(['color' => '#dbeafe']);
        DB::table('roles')->where('name', 'pengguna')->update(['color' => '#d9f5e6']);
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('color');
        });
    }
};