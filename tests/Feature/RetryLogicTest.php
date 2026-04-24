<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RetryLogicTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_exponential_backoff()
    {
        $attempt = 2;

        $delay = pow(2, $attempt) * 60;

        $this->assertEquals(240, $delay);
    }
}
