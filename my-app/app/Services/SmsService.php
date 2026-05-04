<?php

namespace App\Services;

use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $client;
    protected $fromNumber;

    public function __construct()
    {
        $credentials = new Basic(
            config('services.vonage.api_key'),
            config('services.vonage.api_secret')
        );
        
        $this->client = new Client($credentials);
        $this->fromNumber = config('services.vonage.from_number');
    }

    public function send($to, $message)
    {
        try {
            // Remove + if present and ensure format
            $to = ltrim($to, '+');
            
            Log::info('SMS Attempt', [
                'to' => $to,
                'from' => $this->fromNumber,
                'message' => $message
            ]);

            $sms = new SMS($to, $this->fromNumber, $message);
            $response = $this->client->sms()->send($sms);
            
            $message = $response->current();
            
            Log::info('SMS Response', [
                'to' => $to,
                'status' => $message->getStatus(),
                'message_id' => $message->getMessageId(),
                'network' => $message->getNetwork()
            ]);
            
            if ($message->getStatus() == 0) {
                Log::info('SMS Success', ['to' => $to]);
                return true;
            } else {
                Log::error('SMS Failed', [
                    'to' => $to,
                    'status' => $message->getStatus(),
                    'error' => $message->getBody()
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('SMS Exception', [
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
