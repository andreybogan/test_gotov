<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'start_at' => fake()->dateTimeBetween('-1 years', now()),
            'slug' => fake()->slug(3),
            'description' => fake()->randomHtml(),
            'sub_description' => fake()->randomHtml(),
            'status' => fake()->randomElement(['черновик', 'активен', 'закрыт']),
            'donation_amount' => fake()->numberBetween(0,10000),
            'sort_order' => fake()->numberBetween(1000000,1000010),
        ];
    }
}
