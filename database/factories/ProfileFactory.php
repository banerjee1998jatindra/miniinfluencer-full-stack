<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->userName(),
            'normalized_username' => fake()->unique()->userName(),
            'status' => fake()->randomElement(['pending','fetched','failed']),
            'followers_count' => rand(1000,100000),
            'following_count' => rand(100,1000),
            'posts_count' => rand(10,500),
            'last_refreshed_at' => now(),
        ];
    }
}
