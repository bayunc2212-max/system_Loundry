<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'unit_type' => fake()->randomElement(['kg', 'satuan']),
            'price' => fake()->numberBetween(3000, 20000),
            'estimated_days' => fake()->numberBetween(1, 3),
            'is_active' => true,
        ];
    }
}
