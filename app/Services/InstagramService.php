<?php


namespace App\Services;

use Illuminate\Support\Facades\Http;

class InstagramService
{
    public function fetch(string $username): array
    {
        $token = config('services.apify.token');
        
        $url = "https://api.apify.com/v2/acts/apify~instagram-profile-scraper/run-sync-get-dataset-items?token=$token";

        $response = Http::timeout(30)->post($url, [
            'usernames' => [$username],
        ]);

        if ($response->failed()) {
            throw new \Exception('API failed');
        }

        $data = $response->json();

        if (!isset($data[0])) {
            throw new \Exception('Profile not found');
        }

        $profile = $data[0];

        return [
            'followers' => $profile['followersCount'] ?? 0,
            'following' => $profile['followsCount'] ?? 0,
            'posts' => $profile['postsCount'] ?? 0,
            'bio' => $profile['biography'] ?? null,
            'profile_pic' => $profile['profilePicUrl'] ?? null,
        ];
    }
}