<?php

namespace Database\Factories;

use App\Models\Church;
use App\Models\Circuit;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Delegates>
 */
class DelegatesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Ensure at least one church exists
        $church = Church::inRandomOrder()->first();
        if (!$church) {
            $church = Church::factory()->create(); // Create with valid church_name
        }
        $circuit = $church->circuit;
        $zone = $circuit->zone;

        return [
            'last_name' => $this->faker->lastName,
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->optional()->lastName,
            'church_id' => $church->id,
            'circuit_id' => $circuit->id,
            'zone_id' => $zone->id, // Corrected to use zone ID
            'age' => $this->faker->numberBetween(10, 30),
            'role' => $this->faker->randomElement(['delegate', 'pastor', 'driver', 'guardian', 'working committee']),
            'is_pk' => $this->faker->randomElement(['yes', 'no']),
            'concerns' => $this->faker->sentence,
        ];
    }
}
