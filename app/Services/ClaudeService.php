<?php

namespace App\Services;

use Anthropic\Client;

class ClaudeService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client(
            apiKey: config('services.anthropic.api_key')
        );
    }

    public function sendMessage(string $message): string
    {
        $response = $this->client->messages->create(
            maxTokens: 500,
            messages: [
                [
                    'role' => 'user',
                    'content' => $message,
                ],
            ],
            model: 'claude-opus-5-5',
        );

        foreach ($response->content as $content) {
            if ($content->type === 'text') {
                return $content->text;
            }
        }

        return 'No response was received from Claude.';
    }
}
