<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Grooming Basic',
                'type' => 'grooming',
                'price' => 50000,
            ],
            [
                'name' => 'Grooming Lengkap',
                'type' => 'grooming',
                'price' => 90000,
            ],
            [
                'name' => 'Suite Room',
                'type' => 'penitipan',
                'description' => 'Kamar Suite untuk layanan penitipan kucing.',
                'price' => 140000,
                'is_active' => true,
            ],
            [
                'name' => 'VIP Room',
                'type' => 'penitipan',
                'description' => 'Kamar VIP untuk layanan penitipan kucing.',
                'price' => 150000,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }

        // Nonaktifkan layanan penitipan lama.
        Service::where('name', 'Penitipan Harian')
            ->update(['is_active' => false]);
    }
}