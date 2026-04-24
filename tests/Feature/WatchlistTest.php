<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Profile;


class WatchlistTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_watchlist_returns_profiles()
    {
        Profile::factory()->create([
            'normalized_username' => 'testuser'
        ]);

        $response = $this->get('/watchlist');

        $response->assertStatus(200);
    }
}
