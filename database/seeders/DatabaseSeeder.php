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

        // Seed Zone 1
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
            'Pindasan Alliance Church',
            'San Isidro Alliance Church (Mt. Olives)',
            'New Bohol Alliance Church',
            'Tagum EFFC Alliance Church',
            'Amazing Grace Alliance Church (Liboganon)',
            'Laak Alliance Church',
            'Dujali Alliance Church',
            'Sawata Alliance Church',
            'Binasbas Alliance Church',
            'Dujali Alliance Church (Mt. Olives)',
            'Talaingod Alliance Church',
            'Anibongan Alliance Church',
            'Asuncion Alliance Church',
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
            'San Vicente Alliance Church (Mt. Zion)',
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
            'San Isidro Alliance Gospel Church (Mt. Carmel)',
            'Panabo Compassion and Missionary Alliance Fellowship',
            'San Marcos Alliance Church',
        ];
        foreach ($mtCarmelChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $mtCarmel->id,
            ]);
        }

        // Seed Zone 2
        $zone2 = Zone::create(['zone_name' => 'Zone 2']);

        // Exodus Circuit
        $exodus = Circuit::create([
            'circuit_name' => 'Exodus',
            'zone_id' => $zone2->id,
        ]);
        $exodusChurches = [
            'New Bataan Alliance Church',
            'Cogonon Alliance Church',
            'Tambolibid Alliance Church',
            'Magcagong Alliance Church',
            'Nabunturan Alliance Church',
            'Montevista Alliance Church',
            'Compostela Alliance Church',
            'Andap Alliance Church',
            'San Vicente Alliance Church (Exodus)',
            'Cabidianan Alliance Church',
            'Matilo Alliance Church',
            'New Katipunan Alliance Church',
            'Libasan Alliance Church',
            'Linda Alliance Church',
            'Maragusan Alliance Church',
            'Cagan Alliance Church',
            'Baklog Alliance Church',
            'Prosperidad Alliance Church',
            'New Alegria Alliance Church',
        ];
        foreach ($exodusChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $exodus->id,
            ]);
        }

        // Genesis Circuit
        $genesis = Circuit::create([
            'circuit_name' => 'Genesis',
            'zone_id' => $zone2->id,
        ]);
        $genesisChurches = [
            'Paloc Alliance Church',
            'Manangcol Alliance Church',
            'Malamodao Alliance Church',
            'Basag Alliance Church',
            'Panibasan Alliance Church',
            'Andili Alliance Church',
            'Mipangi Main Alliance Church',
            'Mipangi Center Alliance Church',
            'Mawab Alliance Church',
        ];
        foreach ($genesisChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $genesis->id,
            ]);
        }

        // Seed Zone 3
        $zone3 = Zone::create(['zone_name' => 'Zone 3']);

        // Mt. Moriah Circuit
        $mtMoriah = Circuit::create([
            'circuit_name' => 'Mt. Moriah',
            'zone_id' => $zone3->id,
        ]);
        $mtMoriahChurches = [
            'Monkayo Alliance Gospel Church',
            'Christian Fellowship of Monkayo',
            'Pasian Alliance Church',
            'Baylo Alliance Gospel Church',
            'Union Alliance Church',
            'Upper Buay Alliance Church',
            'Mountain Faith Alliance Church',
            'Tubo-Tubo Alliance Church',
            'Naboc Alliance Church',
            'Lagab Alliance Church',
            'Olaycon Alliance Church',
            'Banlag Alliance Church',
            'Haguimitan Alliance Church',
            'Mountain Top Alliance Church',
            'Casoon Alliance Church',
            'Cabangkalan Alliance Church',
            'Nursery Alliance Church',
            'Anagase Alliance Church',
            'Sapdan Alliance Church',
            'Calinogan Alliance Church',
            'San Isidro Alliance Church (Mt. Moriah)',
            'Santa Monica Alliance Church',
            'Magaad Alliance Church (Mt. Moriah)',
            'Cambaoto Alliance Church',
        ];
        foreach ($mtMoriahChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $mtMoriah->id,
            ]);
        }

        // Mt. Horeb Circuit
        $mtHoreb = Circuit::create([
            'circuit_name' => 'Mt. Horeb',
            'zone_id' => $zone3->id,
        ]);
        $mtHorebChurches = [
            'Langkilaan Alliance Church',
            'Pulang Lupa Alliance Church',
            'Trento Alliance Church',
            'Bunawan Alliance Church',
            'Sta. Josefa Alliance Church',
            'La Fortuna Alliance Church',
            'Living Fountain Alliance Church (Loreto)',
            'Bayugan 3 Alliance Church',
            'Salvacion Proper Alliance Church',
            'Salvacion Gate Alliance Church',
            'Sikahoy Alliance Church',
            'Mangagoy Alliance Church',
            'Bislig Alliance Church',
            'Tagbina Alliance Church',
            'Magaad Alliance Church (Mt. Horeb)',
            'Tudela Alliance Church',
            'San Isidro Alliance Church (Mt. Horeb)',
            'Kapatungan Alliance Church',
            'Cahian Alliance Church',
            'Binucayan Alliance Church',
            'Sayon Alliance Church',
        ];
        foreach ($mtHorebChurches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $mtHoreb->id,
            ]);
        }

        // Seed Zone 4
        $zone4 = Zone::create(['zone_name' => 'Zone 4']);

        // Cluster 1: Agusan Sur Churches
        $cluster1 = Circuit::create([
            'circuit_name' => 'Cluster 1: Agusan Sur Churches',
            'zone_id' => $zone4->id,
        ]);
        $cluster1Churches = [
            'Bahbah Alliance Church',
            'Barobo Alliance Fellowship',
            'Bayugan City Alliance Church',
            'Desamparados Alliance Church',
            'Marbon Alliance Church',
            'Piglawigan Alliance Church',
            'San Francisco Alliance Church',
            'Sibagat Alliance Church',
        ];
        foreach ($cluster1Churches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $cluster1->id,
            ]);
        }

        // Cluster 2
        $cluster2 = Circuit::create([
            'circuit_name' => 'Cluster 2',
            'zone_id' => $zone4->id,
        ]);
        $cluster2Churches = [
            'Bayabas Alliance Fellowship',
            'Mabuhay Alliance Church',
            'Madrid Alliance Church',
            'Panaosawon Alliance Church',
            'Tandag City Alliance Church',
        ];
        foreach ($cluster2Churches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $cluster2->id,
            ]);
        }

        // Cluster 3: Agusan Norte/Surigao Norte Churches
        $cluster3 = Circuit::create([
            'circuit_name' => 'Cluster 3: Agusan Norte/Surigao Norte Churches',
            'zone_id' => $zone4->id,
        ]);
        $cluster3Churches = [
            'Baan Alliance Church',
            'Batuan Alliance Fellowship',
            'Butuan City Alliance Church',
            'Cabadbaran City Christian and Missionary Alliance Church',
            'Christ the King of Glory Alliance Church',
            'Honrado Alliance Church',
            'Surigao City Alliance Church',
            'Talo-ao Alliance Church',
        ];
        foreach ($cluster3Churches as $churchName) {
            Church::create([
                'church_name' => $churchName,
                'circuit_id' => $cluster3->id,
            ]);
        }

        // Seed 200 delegates
       // Delegates::factory()->count(200)->create();
    }
}
