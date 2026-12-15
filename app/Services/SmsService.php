<?php

namespace App\Services;

use AfricasTalking\SDK\AfricasTalking;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * @var \AfricasTalking\SDK\AfricasTalking|null
     */
    protected $client;

    public function __construct()
    {
        $username = config('services.africastalking.username', 'sandbox');
        $apiKey = config('services.africastalking.api_key');

        if ($username && $apiKey) {
            try {
                $this->client = new AfricasTalking($username, $apiKey);
            } catch (\Exception $e) {
                Log::warning('Failed to initialize Africa\'s Talking client: ' . $e->getMessage());
                $this->client = null;
            }
        }
    }

    public function sendMessage(string $to, string $message)
    {
        if (!$this->client) {
            Log::warning('Africa\'s Talking not configured');
            return false;
        }

        try {
            $sms = $this->client->sms();
            $result = $sms->send([
                'to' => $to,
                'message' => $message,
                'from' => config('services.africastalking.sender_id', 'Taigon'),
            ]);

            Log::info('SMS sent', ['to' => $to, 'response' => $result]);
            return $result;

        } catch (\Exception $e) {
            Log::error('SMS error: ' . $e->getMessage());
            return false;
        }
    }
}
