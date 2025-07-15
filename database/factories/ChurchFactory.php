<?php

namespace Database\Factories;

use App\Models\Church;
use App\Models\Circuit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChurchFactory extends Factory
{
    protected $model = Church::class;

    public function definition(): array
    {
        return [
            'church_name' => $this->faker->unique()->company . ' Church', // Always provide a unique church_name
            'circuit_id' => Circuit::inRandomOrder()->first()->id ?? Circuit::factory()->create()->id,
        ];
    }
}
