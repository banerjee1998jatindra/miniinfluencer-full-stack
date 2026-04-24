<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;

class RateLimiterService
{
    private int $maxTokens = 10;
    private int $refillRate = 10;

    public function allow(): bool
    {
        $key = 'api_tokens';

        $tokens = Cache::get($key, $this->maxTokens);

        if ($tokens <= 0) {
            return false;
        }

        Cache::put($key, $tokens - 1, 60);

        return true;
    }
}
