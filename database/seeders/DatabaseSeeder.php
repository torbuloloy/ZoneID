<?php

namespace Database\Seeders;

use App\Models\Circuit;
use App\Models\Delegates;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed a test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed 5 zones
        Zone::factory()->count(5)->create();

        // Seed 20 circuits, each linked to a random zone
        Circuit::factory()->count(20)->create();

        // Seed 200 delegates, each linked to a random circuit and its corresponding zone
        Delegates::factory()->count(200)->create();
    }
}
