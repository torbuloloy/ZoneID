<?php

namespace Database\Factories;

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
        $circuit = Circuit::inRandomOrder()->first() ?? Circuit::factory()->create();
        $zone = Zone::find($circuit->zone_id);

        return [
            'last_name' => $this->faker->lastName,
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->boolean(70) ? $this->faker->lastName : null,
            'church' => $this->faker->company . ' Church',
            'circuit' => $circuit->circuit_name,
            'circuit_id' => $circuit->id,
            'zone_id' => $zone ? $zone->id : Zone::factory()->create()->id,
            'age' => $this->faker->numberBetween(18, 80),
            'concerns' => $this->faker->sentence,
        ];
    }
}
