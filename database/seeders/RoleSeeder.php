<?php

namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(
            ['name' => 'admin'],
            ['description' => 'Memiliki akses penuh untuk mengelola sistem dan pengguna.']
        );

        Role::firstOrCreate(
            ['name' => 'pekerja'],
            ['description' => 'Mengelola proses pengerjaan dan status laundry.']
        );

        Role::firstOrCreate(
            ['name' => 'pengguna'],
            ['description' => 'Dapat mengakses layanan dan memantau pesanan laundry.']
        );
    }
}
