<?php

namespace Database\Seeders;

use App\Models\Cat;
use App\Models\User;
use Illuminate\Database\Seeder;

class CatSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::role('pengguna')->first();

        if (! $user) {
            return;
        }

        Cat::updateOrCreate(
            ['user_id' => $user->id, 'name' => 'Mochi'],
            ['breed' => 'Domestik', 'birth_date' => '2024-03-01', 'special_notes' => 'Takut suara vacuum']
        );
    }
}