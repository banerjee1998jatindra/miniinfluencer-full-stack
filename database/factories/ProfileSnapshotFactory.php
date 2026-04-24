<?php

namespace Database\Factories;

use App\Models\ProfileSnapshot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProfileSnapshot>
 */
class ProfileSnapshotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'followers_count' => rand(1000,100000),
            'following_count' => rand(100,1000),
            'posts_count' => rand(10,500),
            'fetched_at' => now(),
        ];
    }
}
