<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 1oyli 6oyli va 1 yillik obunalar,
            'name' => '1 Month Subscription',
            'duration_months' => 1,
            'discount_percent' => rand(1, 50),
            'price' => 9.99,
        ];
    }
}
