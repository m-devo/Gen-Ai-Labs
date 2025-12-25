<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class HuggingFaceService
{
    private Client $client;
    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.huggingface.api_key');
        $this->model  = config('services.huggingface.model');

        $this->client = new Client([
            'base_uri' => 'https://router.huggingface.co',
            'timeout'  => 60,
        ]);
    }

    public function chat(array $messages, array $options = []): array
    {
        try {
            // Normalize messages to OpenAI-compatible format
            $normalizedMessages = array_map(function ($msg) {
                return [
                    'role' => in_array($msg['role'], ['system', 'user', 'assistant'])
                        ? $msg['role']
                        : 'user',
                    'content' => (string) ($msg['content'] ?? ''),
                ];
            }, $messages);

            $response = $this->client->post('/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'model'       => $options['model'] ?? $this->model,
                    'messages'    => $normalizedMessages,
                    'temperature' => $options['temperature'] ?? 0.7,
                    'max_tokens'  => $options['max_tokens'] ?? 1000,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return [
                'success' => true,
                'content' => $data['choices'][0]['message']['content'] ?? '',
                'model'   => $data['model'] ?? 'huggingface',
                'tokens'  => $data['usage']['total_tokens'] ?? 0,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }
}
