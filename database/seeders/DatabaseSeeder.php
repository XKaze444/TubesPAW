<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->call([
            RoleSeeder::class,
            PermissionTableSeeder::class,
        ]);

        $akun = [
            [
                'name' => 'Admin',
                'email' => 'admin@test.com',
                'role' => User::ROLE_ADMIN
            ],
            [
                'name' => 'Pekerja',
                'email' => 'pekerja@test.com',
                'role' => User::ROLE_PEKERJA
            ],
        ];

        foreach ($akun as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);

            $user->forceFill([
                'name' => $data['name'],
                'role' => $data['role'],
                'password' => Hash::make('password123'),
            ])->save();

            $user->syncRoles([$data['role']]);
        }

        $this->call(ServiceSeeder::class);
        $this->call(CatSeeder::class);
    }
}
