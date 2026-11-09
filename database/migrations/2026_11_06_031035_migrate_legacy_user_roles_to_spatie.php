<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            // Ambil semua akun yang memiliki role lama.
            $users = DB::table('users')
                ->whereNotNull('role')
                ->get(['id', 'role']);

            foreach ($users as $user) {
                $roleName = trim($user->role);

                if ($roleName === '') {
                    continue;
                }

                // Cari role berdasarkan nama.
                $role = DB::table('roles')
                    ->where('name', $roleName)
                    ->where('guard_name', 'web')
                    ->first();

                // Buat role jika belum tersedia.
                if (!$role) {
                    $roleId = DB::table('roles')->insertGetId([
                        'name' => $roleName,
                        'guard_name' => 'web',
                        'description' => $roleName === 'admin'
                            ? 'Administrator sistem.'
                            : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $roleId = $role->id;
                }

                // Hubungkan akun dengan role Spatie.
                DB::table('model_has_roles')->insertOrIgnore([
                    'role_id' => $roleId,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $user->id,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Sengaja tidak menghapus relasi maupun role.
        // Menghapusnya otomatis berisiko menghilangkan
        // assignment yang mungkin sudah digunakan setelah migrasi.
    }
};