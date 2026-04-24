<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle(Request $request, string $provider)
    {
        $signature = $request->header('X-Webhook-Signature');
        $timestamp = $request->header('X-Webhook-Timestamp');
        $requestId = $request->header('X-Request-Id');

        $payload = $request->getContent();

        $secret = config('services.webhook.secret') ?? 'testsecret';

        if (!$signature || !$requestId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($timestamp && abs(time() - (int)$timestamp) > 300) {
            return response()->json(['error' => 'Expired'], 401);
        }

        $signedPayload = $timestamp
            ? $timestamp . '.' . $payload
            : $payload;

        $expected = hash_hmac('sha256', $signedPayload, $secret);

        if (!hash_equals($expected, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        if (cache()->has("webhook:$requestId")) {
            return response()->json(['error' => 'Duplicate'], 409);
        }

        cache()->put("webhook:$requestId", true, now()->addMinutes(10));

        dispatch(function () use ($payload, $provider) {
            Log::info('Webhook received', [
                'provider' => $provider,
                'payload' => json_decode($payload, true),
            ]);
        });

        return response()->json(['status' => 'accepted'], 200);
    }
}
