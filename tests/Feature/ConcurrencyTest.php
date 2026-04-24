<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use App\Models\Profile;
use App\Jobs\FetchProfileJob;

class ConcurrencyTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_only_one_job_executes()
    {
        Http::fake([
            '*' => Http::response([
                'followers' => 1000,
                'following' => 100,
                'posts' => 10,
                'bio' => 'test',
                'profile_picture' => 'img.jpg'
            ])
        ]);

        $profile =Profile::factory()->create();

        dispatch(new FetchProfileJob($profile->id));
        dispatch(new FetchProfileJob($profile->id));

        // run worker once
        \Artisan::call('queue:work --once');

        $this->assertDatabaseCount('profile_snapshots', 1);
    }
}
