<?php

namespace App\Services;

use GuzzleHttp\Client;
use Exception;

class OpenAIService
{
    private Client $client;
    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('services.openai.api_key');
        $this->model = config('services.openai.model');
    }

    public function chat(array $messages, array $options = []): array
    {
        try {
            $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $options['model'] ?? $this->model,
                    'messages' => $messages,
                    'temperature' => $options['temperature'] ?? 0.7,
                    'max_tokens' => $options['max_tokens'] ?? 1000,
                ],
                'timeout' => 60,
            ]);

            $data = json_decode($response->getBody(), true);

            return [
                'success' => true,
                'content' => $data['choices'][0]['message']['content'],
                'model' => $data['model'],
                'tokens' => $data['usage']['total_tokens'] ?? 0,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function generateImage(string $prompt, array $options = []): array
    {
        try {
            $response = $this->client->post('https://api.openai.com/v1/images/generations', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $options['model'] ?? 'dall-e-2',
                    'prompt' => $prompt,
                    'n' => $options['n'] ?? 1,
                    'size' => $options['size'] ?? '1024x1024',
                ],
                'timeout' => 60,
            ]);

            $data = json_decode($response->getBody(), true);

            return [
                'success' => true,
                'images' => $data['data'],
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
