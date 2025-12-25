# 🎯 AI Chat Hub - Complete Usage Guide

## Table of Contents
1. [Getting Started](#getting-started)
2. [User Registration & Login](#user-registration--login)
3. [Creating Your First Chat](#creating-your-first-chat)
4. [Switching AI Models](#switching-ai-models)
5. [Managing Conversations](#managing-conversations)
6. [Advanced Features](#advanced-features)
7. [API Integration Examples](#api-integration-examples)

## Getting Started

### Prerequisites
- Modern web browser (Chrome, Firefox, Safari, Edge)
- Active internet connection
- Valid API keys for at least one AI service

### First Time Setup
1. Navigate to `http://localhost:8000`
2. Click "Register" to create new account
3. Fill in name, email, and password
4. Verify your email (if configured)
5. Login with your credentials

## User Registration & Login

### Registration
```
1. Click "Register" button
2. Enter:
   - Full Name
   - Email Address
   - Password (min 8 characters)
   - Confirm Password
3. Click "Register"
4. You'll be redirected to dashboard
```

### Login
```
1. Click "Login" button
2. Enter email and password
3. Click "Sign in"
4. You'll see your previous conversations
```

## Creating Your First Chat

### Steps
1. Click "**+ New Chat**" button in sidebar
2. You'll be taken to empty chat interface
3. Select AI model from dropdown
4. Type your message in input field
5. Press Enter or click Send button
6. Wait for AI response

### Example Prompts
```
"Hello! Can you help me write Python code?"
"Explain machine learning in simple terms"
"What are the latest AI trends?"
"Can you summarize this article? [paste text]"
"Help me debug this code: [paste code]"
```

## Switching AI Models

### Available Models

#### 1. GPT-4o Mini (OpenAI)
- **Best For**: General purpose, coding, analysis
- **Speed**: Fast
- **Cost**: Economical
- **Example Use**: Code generation, explanations

#### 2. Hugging Face (Featherless AI)
- **Best For**: Open-source tasks, long context
- **Speed**: Medium
- **Cost**: Variable
- **Example Use**: Text generation, creative writing

#### 3. Google Gemini
- **Best For**: Multimodal tasks, analysis
- **Speed**: Fast
- **Cost**: Reasonable
- **Example Use**: Complex reasoning, research

### How to Switch
1. Look for model dropdown at bottom of chat
2. Click dropdown to see available models
3. Select new model
4. Type your message
5. New response will use selected model

### Example Comparison
```
Same Question: "Explain quantum computing"

GPT-4o Mini response: [Technical, concise]
Hugging Face response: [Detailed, comprehensive]
Gemini response: [Analytical, structured]
```

## Managing Conversations

### View Conversation History
- **Sidebar**: Shows all conversations sorted by recent
- **Click**: Any conversation to view messages
- **Title**: Auto-generated from first message

### Conversation Actions

#### Rename Conversation
- Currently shows title from first message
- Edit the route or database to rename

#### Delete Conversation
1. Open conversation
2. Click "Delete" button in header
3. Confirm deletion
4. All messages will be permanently removed

#### Switch Between Conversations
1. Click any conversation in sidebar
2. View all messages in that conversation
3. Continue chatting or view history

## Advanced Features

### Message Features

#### Formatting
Messages support basic formatting:
- **Bold**: `**text**`
- *Italic*: `*text*`
- `Code`: `` `text` ``

#### Message Information
- **Role**: User or Assistant
- **Time**: When message was sent
- **Model**: Which AI model created it
- **Tokens**: Token usage (if available)

### Keyboard Shortcuts
- **Enter**: Send message
- **Shift+Enter**: New line in message
- **Tab**: Focus model selector

### Search & Organization
- Conversations shown in sidebar
- Most recent at top
- Click to switch between conversations
- Titles help identify topics

## API Integration Examples

### Using the Chat API

#### Send Message to Specific Model

```javascript
// JavaScript example
const response = await fetch(`/chat/1/send`, {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('[name=csrf-token]').value
  },
  body: JSON.stringify({
    message: 'Tell me a joke',
    model: 'gpt-4o-mini'
  })
});

const data = await response.json();
console.log(data.message.content);
```

#### Get Available Models

```javascript
const response = await fetch('/api/models');
const models = await response.json();

models.forEach(model => {
  console.log(`${model.icon} ${model.name} - ${model.description}`);
});
```

### Laravel Backend Examples

#### Create Conversation
```php
$conversation = auth()->user()->conversations()->create([
    'title' => 'My First Chat',
    'model' => 'gpt-4o-mini',
]);
```

#### Send Message via Service
```php
$aiService = app(AIService::class);

$result = $aiService->sendMessage(
    $conversation,
    'Hello, world!',
    'gpt-4o-mini'
);

if ($result['success']) {
    echo "Response: " . $result['content'];
}
```

#### Get Conversation History
```php
$conversation = Conversation::find(1);

$messages = $conversation->messages()
    ->orderBy('created_at', 'asc')
    ->get();

foreach ($messages as $msg) {
    echo "{$msg->role}: {$msg->content}\n";
}
```

## Tips & Tricks

### Optimize Your Prompts
1. **Be Specific**: Give clear, detailed instructions
2. **Provide Context**: Share relevant background
3. **Break Down**: Complex tasks into smaller parts
4. **Use Examples**: Show what you want as output

### Best Practices
- ✅ Save important conversations
- ✅ Try different models for different tasks
- ✅ Check token usage to understand costs
- ✅ Give feedback for better responses
- ❌ Don't share sensitive data
- ❌ Don't rely solely on AI for critical decisions

### Common Use Cases

#### Code Generation
```
Model: GPT-4o Mini
Prompt: "Write a Python function that..."
```

#### Content Writing
```
Model: Gemini
Prompt: "Write a blog post about..."
```

#### Research & Analysis
```
Model: Hugging Face
Prompt: "Analyze the following data..."
```

#### Brainstorming
```
Model: Mix and match
Prompt: "Generate creative ideas for..."
```

## Troubleshooting

### Chat Won't Send
- ✓ Check internet connection
- ✓ Verify API key in .env file
- ✓ Check browser console for errors
- ✓ Try refreshing page

### Slow Response
- ✓ Model may be overloaded, try again
- ✓ Network might be slow
- ✓ Switch to faster model
- ✓ Keep conversation shorter

### Model Error
- ✓ Verify API key is correct
- ✓ Check API key has proper permissions
- ✓ Ensure token isn't expired
- ✓ Try different model

### Session Timeout
- ✓ Login again
- ✓ Close other tabs with same app
- ✓ Clear browser cache
- ✓ Check cookies are enabled

## Feature Requests & Support

### Request New Features
1. Open GitHub Issues
2. Describe the feature
3. Explain use case
4. Provide examples

### Report Bugs
1. Describe the issue
2. Steps to reproduce
3. Expected vs actual behavior
4. Browser/OS information

## Settings & Preferences

### Environment Variables
Edit `.env` to configure:
```
OPENAI_API_KEY=your-key
HUGGINGFACE_API_KEY=your-token
GEMINI_API_KEY=your-key
```

### Database
- SQLite (dev): `database/database.sqlite`
- MySQL (production): Update `.env`

### Logging
Check `storage/logs/laravel.log` for errors

## Security & Privacy

### Your Data
- ✓ Conversations saved in local database
- ✓ API keys never logged or exposed
- ✓ Messages encrypted in transit (HTTPS)
- ✓ Only you can view your conversations

### API Usage
- ✓ Minimize sensitive data in prompts
- ✓ Review API usage in provider dashboards
- ✓ Monitor billing in account settings
- ✓ Revoke tokens if compromised

## FAQ

**Q: Can I export my conversations?**
A: Currently, you can copy messages. We're working on export feature.

**Q: What's the maximum message length?**
A: 5000 characters per message (configurable).

**Q: Can I use multiple accounts?**
A: Yes! Register different accounts and login to switch.

**Q: Are conversations private?**
A: Yes! Only you can view your conversations.

**Q: How do I clear history?**
A: Delete individual conversations or reset database.

**Q: Which model is cheapest?**
A: GPT-4o Mini is most economical for general use.

**Q: Can I use custom models?**
A: Yes! Add new service in `app/Services/` and integrate.

## Next Steps

1. ✅ Complete setup
2. ✅ Create first conversation
3. ✅ Try all 3 models
4. ✅ Explore advanced features
5. ✅ Integrate with your workflow
6. ✅ Customize for your needs

Happy chatting! 🎉
