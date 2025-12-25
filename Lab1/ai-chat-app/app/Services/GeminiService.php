<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class GeminiService
{
    private Client $client;
    private string $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('services.gemini.api_key');
    }

    public function chat(array $messages, array $options = []): array
    {
        try {
            // Build a single prompt string from the conversation to avoid
            // malformed nested structures. Use role prefixes for context.
            $promptParts = array_map(function ($msg) {
                $role = $msg['role'] ?? 'user';
                $prefix = $role === 'user' ? "User: " : ($role === 'assistant' ? "Assistant: " : "{$role}: ");
                return $prefix . $msg['content'];
            }, $messages);

            $promptText = implode("\n", $promptParts);

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            [ 'text' => $promptText ],
                        ],
                    ],
                ],
            ];

            $response = $this->client->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent',
                [
                    'headers' => [
                        'x-goog-api-key' => $this->apiKey,
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $payload,
                    'timeout' => 60,
                ]
            );

            $data = json_decode($response->getBody(), true);

            // Robustly extract text from response parts whether they are
            // objects with `text` or plain strings.
            $content = '';
            $candidate = $data['candidates'][0] ?? null;
            if ($candidate && isset($candidate['content'])) {
                $parts = $candidate['content']['parts'] ?? $candidate['content'] ?? [];
                if (is_array($parts)) {
                    foreach ($parts as $p) {
                        if (is_array($p) && isset($p['text'])) {
                            $content .= $p['text'];
                        } elseif (is_string($p)) {
                            $content .= $p;
                        }
                    }
                }
            }

            return [
                'success' => true,
                'content' => $content,
                'model' => 'gemini-2.5-flash',
                'tokens' => 0,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
