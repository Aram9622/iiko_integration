<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dishe>
 */
class DisheFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => fake()->title(),
            'description' => fake()->text(100),
            'price' => rand(100, 1000),
            'weight' => rand(1, 500),
            'kcal' => rand(1, 500),
        ];
    }
}
