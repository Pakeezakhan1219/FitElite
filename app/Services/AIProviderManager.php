<?php

namespace App\Services;
use Exception;

class AIProviderManager
{
    /**
     * Create a new class instance.
     */
    public function __construct( protected GeminiService $gemini,
        protected ClaudeService $claude)
    {
        //
    }

     public function sendMessage(string $message): array
    {
        // Try Gemini first
        try {
            $response = $this->gemini->sendMessage($message);

            return [
                'success' => true,
                'provider' => 'Gemini',
                'response' => $response,
            ];
        } catch (Exception $geminiError) {
            // Gemini failed, so try Claude
        }

        // Fallback to Claude
        try {
            $response = $this->claude->sendMessage($message);

            return [
                'success' => true,
                'provider' => 'Claude',
                'response' => $response,
            ];
        } catch (Exception $claudeError) {
            return [
                'success' => false,
                'provider' => null,
                'response' => 'Sorry, the AI service is temporarily unavailable.',
            ];
        }
    }
}
