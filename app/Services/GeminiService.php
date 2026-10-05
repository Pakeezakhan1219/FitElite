<?php

namespace App\Services;

use Gemini;
use GuzzleHttp\Client as GuzzleClient;

class GeminiService
{
    public function sendMessage(string $message): string
    {
        $guzzleClient = new GuzzleClient([
            'force_ip_resolve' => 'v4',
            'timeout' => 30,
        ]);

        $client = Gemini::factory()
            ->withApiKey(config('gemini.api_key'))
            ->withHttpClient($guzzleClient)
            ->make();

        $result = $client
            ->generativeModel(
                model: 'gemini-3.8-flash'
            )
            ->generateContent($message);

        return $result->text();
    }
}
