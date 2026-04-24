<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Queue;
use App\Jobs\FetchProfileJob;
use App\Models\Profile;

class JobDispatchTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_job_is_dispatched()
    {
        Queue::fake();

        $profile = Profile::factory()->create();

        FetchProfileJob::dispatch($profile->id);

        Queue::assertPushed(FetchProfileJob::class);
    }
}
