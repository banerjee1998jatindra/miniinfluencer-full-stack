<?php

namespace App\Jobs;

use App\Models\Profile;
use App\Models\ProfileSnapshot;
use App\Services\InstagramService;
use App\Services\RateLimiterService;
use App\Services\CircuitBreakerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Queue\Queueable;

class FetchProfileJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 30;
    public int $tries = 5;

    public function __construct(public int $profileId)
    {
    }

    public function handle(
        InstagramService $service,
        RateLimiterService $rateLimiter,
        CircuitBreakerService $circuit
    ): void {
        $start = microtime(true);

        $profile = Profile::find($this->profileId);

        if (!$profile) {
            return;
        }

        try {

            if (DB::getDriverName() === 'pgsql') {
                $locked = DB::selectOne(
                    "SELECT pg_try_advisory_lock(?) as locked",
                    [$this->profileId]
                )->locked ?? false;
            } else {
                $locked = cache()->add('lock:profile:' . $this->profileId, true, 10);
            }

            if (!$locked) {
                return;
            }
            if (!app()->environment('testing') && !$rateLimiter->allow()) {
                $this->release(60);
                return;
            }

            if (!app()->environment('testing') && $circuit->isOpen()) {
                $this->release(120);
                return;
            }

            $profile->update(['status' => 'fetching']);

            $data = $service->fetch($profile->normalized_username);

            DB::transaction(function () use ($profile, $data) {

                ProfileSnapshot::create([
                    'profile_id' => $profile->id,
                    'followers_count' => $data['followers'],
                    'following_count' => $data['following'],
                    'posts_count' => $data['posts'],
                    'fetched_at' => now(),
                ]);

                $profile->update([
                    'followers_count' => $data['followers'],
                    'following_count' => $data['following'],
                    'posts_count' => $data['posts'],
                    'bio' => $data['bio'],
                    'profile_picture' => $data['profile_pic'],
                    'status' => 'fetched',
                    'last_refreshed_at' => now(),
                ]);
            });

            $circuit->recordSuccess();

            $this->log('success', $profile->id, $start);

        } catch (\Throwable $e) {

            $message = $e->getMessage();

            if (str_contains($message, '401') || str_contains($message, 'Unauthorized')) {
                $profile->update(['status' => 'failed']);
                $this->log('fatal_401', $profile->id, $start, $message);
                return;
            }

            if (str_contains($message, '404') || str_contains($message, 'not found')) {
                $profile->update(['status' => 'failed']);
                $this->log('fatal_404', $profile->id, $start, $message);
                return;
            }

            if ($this->attempts() < $this->tries) {

                $circuit->recordFailure();

                $delay = pow(2, $this->attempts()) * 60 + rand(0, 30);

                $this->release($delay);

                $this->log('retry', $profile->id, $start, $message);

                return;
            }

            $profile->update(['status' => 'failed']);

            $circuit->recordFailure();

            $this->log('failed', $profile->id, $start, $message);

        } finally {

            if (DB::getDriverName() === 'pgsql') {
                DB::statement("SELECT pg_advisory_unlock(?)", [$this->profileId]);
            } else {
                cache()->forget('lock:profile:' . $this->profileId);
            }
        }
    }

    private function log(string $outcome, int $profileId, float $start, string $error = null): void
    {
        Log::info(json_encode([
            'job_id' => $this->job?->getJobId(),
            'profile_id' => $profileId,
            'attempt' => $this->attempts(),
            'duration_ms' => (int)((microtime(true) - $start) * 1000),
            'outcome' => $outcome,
            'error' => $error,
        ]));
    }
}