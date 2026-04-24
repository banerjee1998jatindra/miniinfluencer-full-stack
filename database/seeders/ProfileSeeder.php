<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\ProfileSnapshot;


class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::factory(1000)->create()->each(function ($profile) {
            ProfileSnapshot::factory(10)->create([
                'profile_id' => $profile->id
            ]);
        });
    }
}
