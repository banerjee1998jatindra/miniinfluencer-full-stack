<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ProfileFetcherService
{
    public function fetch(string $username): array
    {
        $random = rand(1, 10);

        if ($random <= 2) {
            throw new \Exception('Server error', 500);
        }

        if ($random == 3) {
            throw new \Exception('Not found', 404);
        }

        if ($random == 4) {
            throw new \Exception('Unauthorized', 401);
        }

        return [
            'followers' => rand(1000, 100000),
            'following' => rand(100, 1000),
            'posts' => rand(10, 500),
            'bio' => 'Sample bio',
            'profile_picture' => 'https://via.placeholder.com/150',
        ];
    }
}
