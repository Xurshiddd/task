<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Promocode>
 */
class PromocodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->bothify('???###')),
            'discount_percent' => $this->faker->numberBetween(5, 50),
            'expires_at' => $this->faker->optional()->dateTimeBetween('now', '+1 year'),
            'is_active' => $this->faker->boolean(80),
        ];
    }
}
