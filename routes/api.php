<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebhookController;

Route::post('/webhooks/{provider}', [WebhookController::class, 'handle']);

Route::get('/test-api/{username}', function ($username) {
    return app(\App\Services\InstagramService::class)->fetch($username);
});