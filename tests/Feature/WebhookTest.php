<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class WebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_webhook()
    {
        config(['services.webhook.secret' => 'testsecret']);

        $payload = json_encode(['test' => 'data']);
        $timestamp = time();

        $secret = 'testsecret';

        $signature = hash_hmac(
            'sha256',
            $timestamp . '.' . $payload,
            $secret
        );

        $response = $this->withHeaders([
            'X-Webhook-Signature' => $signature,
            'X-Webhook-Timestamp' => $timestamp,
            'X-Request-Id' => '12345',
        ])->call(
            'POST','/api/webhooks/test',[],[],[],[],$payload
        );

        $response->assertStatus(200);
    }

    public function test_invalid_signature()
    {
         $payload = json_encode(['test' => 'data']);
        $timestamp = time();

        $response = $this->withHeaders([
            'X-Webhook-Signature' => 'wrong',
            'X-Webhook-Timestamp' => $timestamp,
            'X-Request-Id' => '12345',
        ])->call(
            'POST',
            '/api/webhooks/test',
            [],
            [],
            [],
            [],
            $payload
        );

        $response->assertStatus(401);
    }
}
