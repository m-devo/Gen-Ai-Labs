<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use Exception;

class AIService
{
    private OpenAIService $openAI;
    private HuggingFaceService $huggingFace;
    private GeminiService $gemini;

    public function __construct(
        OpenAIService $openAI,
        HuggingFaceService $huggingFace,
        GeminiService $gemini
    ) {
        $this->openAI = $openAI;
        $this->huggingFace = $huggingFace;
        $this->gemini = $gemini;
    }

    public function sendMessage(Conversation $conversation, string $userMessage, string $selectedModel): array
    {
        // Save user message
        $conversation->messages()->create([
            'role' => 'user',
            'content' => $userMessage,
            'model_used' => $selectedModel,
        ]);

        // Get conversation history
        $messages = $conversation->messages()
            ->latest('id')
            ->limit(20)
            ->get()
            ->reverse()
            ->map(fn ($msg) => [
                'role' => $msg->role,
                'content' => $msg->content,
            ])
            ->toArray();

        // Get AI response
        $response = $this->getAIResponse($messages, $selectedModel);

        if ($response['success']) {
            // Save assistant message
            $message = $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $response['content'],
                'model_used' => $response['model'],
                'tokens_used' => $response['tokens'] ?? 0,
            ]);

            return [
                'success' => true,
                'message' => $message,
                'content' => $response['content'],
            ];
        }

        return [
            'success' => false,
            'error' => $response['error'],
        ];
    }

    private function getAIResponse(array $messages, string $model): array
    {
        return match ($model) {
            'gpt-4o-mini' => $this->openAI->chat($messages),
            'huggingface' => $this->huggingFace->chat($messages),
            'gemini' => $this->gemini->chat($messages),
            default => [
                'success' => false,
                'error' => 'Unknown model',
            ],
        };
    }

    public function getAvailableModels(): array
    {
        return [
            [
                'id' => 'gpt-4o-mini',
                'name' => 'GPT-4o Mini',
                'provider' => 'OpenAI',
                'description' => 'Fast and efficient model from OpenAI',
                'icon' => '🤖',
            ],
            [
                'id' => 'huggingface',
                'name' => 'Hugging Face',
                'provider' => 'Hugging Face',
                'description' => 'QRWKV-72B by Featherless AI',
                'icon' => '🤗',
            ],
            [
                'id' => 'gemini',
                'name' => 'Gemini',
                'provider' => 'Google',
                'description' => 'Advanced model by Google',
                'icon' => '✨',
            ],
        ];
    }
}
