<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Jobs\SendWelcomeEmail as SendWelcomeEmailJob;
use Illuminate\Support\Facades\Log;

class SendWelcomeEmail
{
    public function handle(UserRegistered $event): void
    {
        try {
            SendWelcomeEmailJob::dispatch($event->user);
            Log::info('Welcome email job dispatched', ['user_id' => $event->user->id]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch welcome email job', [
                'user_id' => $event->user->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}