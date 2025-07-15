<?php

namespace Database\Seeders;

use App\Models\Church;
use App\Models\Circuit;
use App\Models\Delegates;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate tables to avoid duplicates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Zone::truncate();
        Circuit::truncate();
        Church::truncate();
        Delegates::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Seed a test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed Zone 1 with real data
        $zone1 = Zone::create(['zone_name' => 'Zone 1']);

        // Mt. Olives Circuit
        $mtOlives = Circuit::create([
            'circuit_name' => 'Mt. Olives',
            'zone_id' => $zone1->id,
        ]);
        $mtOlivesChurches = [
            'Tagum Alliance Gospel Church',
            'Campo 4 Alliance Gospel Church',
            'Kapalong Alliance Gospel Church',
            'New Corella Alliance Church',
            'Mesaoy Alliance Church',
            'San Juan Alliance Church',
            'La Filipina Alliance Church',
            'Magdum Alliance Gospel Church',
            'Maco Alliance Gospel Church',
            'PCAC (Palm City Alliance Church)',
            'Limbaan Alliance Gospel Church',
            'Apokon Alliance Church',
        ];
        foreach ($mtOlivesChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $mtOlives->id,
            ]);
        }

        // Mt. Zion Circuit
        $mtZion = Circuit::create([
            'circuit_name' => 'Mt. Zion',
            'zone_id' => $zone1->id,
        ]);
        $mtZionChurches = [
            'Pantukan Alliance Church',
            'San Vicente Alliance Church',
            'Mati Alliance Gospel Church',
            'Pugad Lawin Alliance Church',
            'Tagugpo Alliance Church',
            'Lupon Alliance Church',
            'Catumbal Alliance Church',
            'Banaybanay Alliance Gospel Church',
            'San Ignacio Alliance Church',
            'Tibanban Alliance Gospel Church',
        ];
        foreach ($mtZionChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $mtZion->id,
            ]);
        }

        // Mt. Carmel Circuit
        $mtCarmel = Circuit::create([
            'circuit_name' => 'Mt. Carmel',
            'zone_id' => $zone1->id,
        ]);
        $mtCarmelChurches = [
            'Santo Tomas Alliance Gospel Church',
            'Homeland Alliance Gospel Church',
            'Salvacion Alliance Gospel Church',
            'Carmen Alliance Gospel Church',
            'Sto. Niño Alliance Gospel Church',
            'Maduao Alliance Gospel Church',
            'Gredu Alliance Gospel Church',
            'Cebulano Alliance Gospel Church',
            'Southern Davao Alliance Gospel Church',
            'Rilis Alliance Gospel Church',
            'Little Panay Alliance Gospel Church',
            'San Isidro Alliance Gospel Church',
            'Panabo Compassion and Missionary Alliance Fellowship',
            'San Marcos Alliance Church',
        ];
        foreach ($mtCarmelChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $mtCarmel->id,
            ]);
        }

        // Seed Zones 2, 3, 4
        Zone::create(['zone_name' => 'Zone 2']);
        Zone::create(['zone_name' => 'Zone 3']);
        Zone::create(['zone_name' => 'Zone 4']);

        // Seed random circuits for Zones 2, 3, 4
        $zones = Zone::whereIn('zone_name', ['Zone 2', 'Zone 3', 'Zone 4'])->get();
        foreach ($zones as $zone) {
            Circuit::factory()->count(rand(2, 5))->create([
                'zone_id' => $zone->id,
            ]);
        }

        // Seed random churches for Zones 2, 3, 4
        $circuits = Circuit::whereIn('zone_id', $zones->pluck('id'))->get();
        foreach ($circuits as $circuit) {
            Church::factory()->count(rand(5, 15))->create([
                'circuit_id' => $circuit->id,
            ]);
        }

        // Seed 200 delegates
        Delegates::factory()->count(200)->create();
    }
}
