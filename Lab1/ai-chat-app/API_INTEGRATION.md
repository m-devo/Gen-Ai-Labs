# API Integration Documentation

This document provides detailed information about integrating with various AI model APIs used in the AI Chat Hub application.

## Table of Contents
1. [OpenAI GPT-4o Mini](#openai-gpt-4o-mini)
2. [Google Gemini](#google-gemini)
3. [Hugging Face](#hugging-face)
4. [Fireworks](#fireworks)

---

## OpenAI GPT-4o Mini

### Overview
Fast and efficient model from OpenAI, ideal for general-purpose conversations.

### API Documentation
- **Official Docs**: https://platform.openai.com/docs/api-reference/chat/create
- **API Endpoint**: `https://api.openai.com/v1/chat/completions`
- **Method**: POST
- **Model**: `gpt-4o-mini`

### Getting API Key

1. Visit: https://platform.openai.com/api-keys
2. Click "Create new secret key"
3. Copy the key to your `.env` file

### Configuration
```env
OPENAI_API_KEY=sk-proj-your-key-here
OPENAI_MODEL=gpt-4o-mini
```

### Request Format
```json
{
  "model": "gpt-4o-mini",
  "messages": [
    {
      "role": "user",
      "content": "Hello, how are you?"
    }
  ],
  "temperature": 0.7,
  "max_tokens": 1000
}
```

### Response Format
```json
{
  "id": "chatcmpl-...",
  "object": "chat.completion",
  "created": 1234567890,
  "model": "gpt-4o-mini",
  "choices": [
    {
      "index": 0,
      "message": {
        "role": "assistant",
        "content": "I'm doing well, thank you for asking!"
      },
      "finish_reason": "stop"
    }
  ],
  "usage": {
    "prompt_tokens": 10,
    "completion_tokens": 15,
    "total_tokens": 25
  }
}
```

### Pricing
- Input: $0.075 per 1M tokens
- Output: $0.30 per 1M tokens

### Implementation
Located in: `app/Services/OpenAIService.php`

---

## Google Gemini

### Overview
Advanced model from Google with strong reasoning capabilities.

### API Documentation
- **Official Docs**: https://ai.google.dev/api
- **API Endpoint**: `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent`
- **Method**: POST
- **Model**: `gemini-2.5-flash`

### Getting API Key

1. Visit: https://aistudio.google.com/u/3/api-keys
2. Click "Create API key"
3. Select or create a Google Cloud project
4. Copy the key to your `.env` file

### Configuration
```env
GEMINI_API_KEY=your-gemini-key-here
```

### Request Format
```json
{
  "contents": [
    {
      "parts": [
        {
          "text": "Explain quantum computing in simple terms"
        }
      ]
    }
  ]
}
```

### Response Format
```json
{
  "candidates": [
    {
      "content": {
        "parts": [
          {
            "text": "Quantum computing uses quantum bits (qubits)..."
          }
        ],
        "role": "model"
      },
      "finishReason": "STOP",
      "safetyRatings": [...]
    }
  ]
}
```

### Pricing
- Free tier available (limited requests)
- Pro tier for higher usage

### Implementation
Located in: `app/Services/GeminiService.php`

---

## Hugging Face

### Overview
Open-source model from Hugging Face community, running on Featherless AI infrastructure.

### API Documentation
- **Official Docs**: https://huggingface.co/
- **API Endpoint**: `https://router.huggingface.co/v1/chat/completions`
- **Method**: POST
- **Model**: `featherless-ai/QRWKV-72B:featherless-ai`

### Getting API Key

1. Visit: https://huggingface.co/settings/tokens
2. Click "New token"
3. Set permission to "Read" (minimum required)
4. Copy the token to your `.env` file

### Configuration
```env
HUGGINGFACE_API_KEY=your-hf-token-here
HUGGINGFACE_MODEL=featherless-ai/QRWKV-72B:featherless-ai
```

### Available Models
- `featherless-ai/QRWKV-72B:featherless-ai` - Large language model
- Other Hugging Face models supported via the API router

### Request Format
```json
{
  "messages": [
    {
      "role": "user",
      "content": "What is the capital of France?"
    }
  ],
  "model": "featherless-ai/QRWKV-72B:featherless-ai",
  "stream": false,
  "temperature": 0.7,
  "max_tokens": 1000
}
```

### Response Format
```json
{
  "id": "hf-...",
  "object": "text_completion",
  "created": 1234567890,
  "model": "featherless-ai/QRWKV-72B:featherless-ai",
  "choices": [
    {
      "index": 0,
      "message": {
        "role": "assistant",
        "content": "The capital of France is Paris."
      },
      "finish_reason": "stop"
    }
  ],
  "usage": {
    "prompt_tokens": 10,
    "completion_tokens": 8,
    "total_tokens": 18
  }
}
```

### Pricing
- Generally free or very low cost
- No rate limiting for most public models

### Implementation
Located in: `app/Services/HuggingFaceService.php`

---

## Fireworks

### Overview
Fast inference provider for open-source models including Deepseek.

### API Documentation
- **Official Docs**: https://docs.fireworks.ai/
- **API Endpoint**: `https://api.fireworks.ai/inference/v1/chat/completions`
- **Method**: POST

### Getting API Key

1. Visit: https://app.fireworks.ai/settings/users/api-keys
2. Create a new API key
3. Copy the key to your `.env` file

### Configuration
```env
FIREWORKS_API_KEY=your-fireworks-key-here
FIREWORKS_MODEL=accounts/fireworks/models/deepseek-v3p2
```

### Available Models
- `accounts/fireworks/models/deepseek-v3p2` - DeepSeek model
- Various other open-source models

### Request Format
```json
{
  "model": "accounts/fireworks/models/deepseek-v3p2",
  "messages": [
    {
      "role": "user",
      "content": "Hello, how can I help you?"
    }
  ],
  "temperature": 0.7,
  "max_tokens": 1000
}
```

### Response Format
Similar to OpenAI format for compatibility.

### Pricing
- Competitive pricing for open-source models
- Check documentation for current rates

---

## Service Integration Architecture

### AIService Class
The main `AIService` class (`app/Services/AIService.php`) orchestrates all AI model interactions:

```php
public function sendMessage(
    Conversation $conversation, 
    string $userMessage, 
    string $selectedModel
): array
```

This method:
1. Saves user message to database
2. Retrieves conversation history
3. Calls appropriate AI service based on model selection
4. Saves assistant response to database
5. Returns response to user

### Model Selection
```php
private function getAIResponse(array $messages, string $model): array
{
    return match ($model) {
        'gpt-4o-mini' => $this->openAI->chat($messages),
        'huggingface' => $this->huggingFace->chat($messages),
        'gemini' => $this->gemini->chat($messages),
        default => [...],
    };
}
```

---

## Error Handling

All services implement consistent error handling:

```php
return [
    'success' => false,
    'error' => 'API Error Message',
];
```

Common errors handled:
- Invalid API keys
- Rate limiting
- Network timeouts
- Invalid request format
- API service unavailability

---

## Adding a New AI Model

### Step 1: Create Service Class
```php
// app/Services/YourModelService.php
<?php
namespace App\Services;

class YourModelService {
    public function chat(array $messages, array $options = []): array {
        // Implementation
    }
}
```

### Step 2: Update AIService
```php
public function getAIResponse(array $messages, string $model): array
{
    return match ($model) {
        // ... existing models ...
        'your-model' => $this->yourModel->chat($messages),
    };
}

public function getAvailableModels(): array
{
    return [
        // ... existing models ...
        [
            'id' => 'your-model',
            'name' => 'Your Model',
            'provider' => 'Provider Name',
            'description' => 'Description',
            'icon' => '🎯',
        ],
    ];
}
```

### Step 3: Update Configuration
```env
YOUR_MODEL_API_KEY=your-key
YOUR_MODEL_ENDPOINT=https://api.yourmodel.com/v1/chat
```

### Step 4: Update Views
The model will automatically appear in the model selector dropdown.

---

## Best Practices

### Rate Limiting
Each service should implement:
- Request timeout (60 seconds)
- Proper error handling for rate limits
- Token usage tracking

### API Key Security
- Never commit `.env` files with real keys
- Use environment variables for all secrets
- Rotate API keys regularly
- Monitor API usage for unusual activity

### Token Management
- Track token usage per message
- Implement cost tracking if needed
- Monitor API quotas

### Error Recovery
- Implement exponential backoff for retries
- Log all API errors for debugging
- Provide user-friendly error messages

---

## Testing APIs Locally

### Using cURL
```bash
# OpenAI
curl -X POST https://api.openai.com/v1/chat/completions \
  -H "Authorization: Bearer $OPENAI_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "model": "gpt-4o-mini",
    "messages": [{"role": "user", "content": "Hello"}],
    "temperature": 0.7
  }'

# Gemini
curl -X POST "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=$GEMINI_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "contents": [{
      "parts": [{"text": "Hello"}]
    }]
  }'

# Hugging Face
curl -X POST https://router.huggingface.co/v1/chat/completions \
  -H "Authorization: Bearer $HF_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "messages": [{"role": "user", "content": "Hello"}],
    "model": "featherless-ai/QRWKV-72B:featherless-ai"
  }'
```

### Using PHP
```php
$service = app(OpenAIService::class);
$response = $service->chat([
    ['role' => 'user', 'content' => 'Hello']
]);
```

---

## Troubleshooting

### "Invalid API Key"
- Verify key is correctly copied from provider
- Check `.env` file for typos
- Ensure key has appropriate permissions
- Keys may expire - check provider dashboard

### "Rate Limited"
- Implement exponential backoff
- Check API quotas and limits
- Consider upgrading API plan

### "Connection Timeout"
- Check internet connection
- Verify API endpoint is correct
- API service may be down - check status page

### "Invalid Request Format"
- Verify message format matches API specification
- Check all required fields are included
- Review recent API documentation changes

---

## Resources

- [OpenAI Documentation](https://platform.openai.com/docs)
- [Google Gemini API](https://ai.google.dev/api)
- [Hugging Face Hub](https://huggingface.co/)
- [Fireworks AI Docs](https://docs.fireworks.ai/)

---

**Last Updated**: December 23, 2025
