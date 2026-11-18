<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['name' => 'Admin', 'email' => 'admin@agoy.test', 'role' => User::ROLE_ADMIN],
            ['name' => 'Pekerja', 'email' => 'pekerja@agoy.test', 'role' => User::ROLE_PEKERJA],
        ];

        foreach ($akun as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);
            $user->forceFill([
                'name' => $data['name'],
                'role' => $data['role'],
                'password' => Hash::make('password123'),
            ])->save();
        }

        $this->call(ServiceSeeder::class);
        $this->call(CatSeeder::class);
    }
}