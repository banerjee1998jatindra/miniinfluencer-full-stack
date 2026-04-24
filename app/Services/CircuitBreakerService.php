<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;

class CircuitBreakerService
{
    private string $failKey = 'cb_failures';
    private string $openKey = 'cb_open';

    private int $failureThreshold = 10;
    private int $openTime = 120;

    public function isOpen(): bool
    {
        return Cache::has($this->openKey);
    }

    public function recordFailure(): void
    {
        $failures = Cache::increment($this->failKey);

        if ($failures >= $this->failureThreshold) {
            Cache::put($this->openKey, true, $this->openTime);
            Cache::forget($this->failKey);
        }
    }

    public function recordSuccess(): void
    {
        Cache::forget($this->failKey);
        Cache::forget($this->openKey);
    }
}
