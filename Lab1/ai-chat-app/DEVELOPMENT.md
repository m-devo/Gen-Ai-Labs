# 🎯 Development Guide

Complete guide for developing and extending the AI Chat Hub application.

## Table of Contents
1. [Project Architecture](#project-architecture)
2. [Code Structure](#code-structure)
3. [Development Workflow](#development-workflow)
4. [Adding Features](#adding-features)
5. [Debugging](#debugging)
6. [Deployment](#deployment)

---

## Project Architecture

### MVC Pattern
```
Model ← → Controller ← → View
  ↓         ↓              ↓
Database  Business Logic   UI/Frontend
```

### Data Flow
```
1. User Types Message
           ↓
2. Alpine.js captures & sends via AJAX
           ↓
3. ChatController::sendMessage() receives
           ↓
4. AIService processes (gets history, calls API)
           ↓
5. Database stores conversation & message
           ↓
6. Response returned as JSON
           ↓
7. Alpine.js displays in real-time
```

---

## Code Structure

### Controllers (`app/Http/Controllers/`)

**ChatController.php**
- Handles all chat-related routes
- Methods:
  - `index()` - Show dashboard
  - `create()` - Create new conversation
  - `show()` - Display conversation
  - `sendMessage()` - Process message submission
  - `delete()` - Delete conversation
  - `models()` - Return available models

Key Points:
```php
// Authorization - users see only their chats
$this->authorize('view', $conversation);

// Service injection - dependency injection
public function __construct(private AIService $aiService)
```

### Models (`app/Models/`)

**User.php**
```php
// Relationship
$user->conversations()

// Usage
auth()->user()->conversations()->create(...)
```

**Conversation.php**
```php
// Relationships
$conversation->messages()
$conversation->user()

// Usage
$conversation->messages()->create(['role' => 'user', ...])
```

**Message.php**
```php
// Relationship
$message->conversation()

// Usage
$message->model_used  // Which AI generated this
$message->tokens_used // API tokens consumed
```

### Services (`app/Services/`)

**AIService.php** (Orchestrator)
```php
public function sendMessage(Conversation $conversation, 
                           string $message, 
                           string $model)

// Returns:
[
    'success' => true,
    'message' => Message object,
    'content' => 'AI response text',
]
```

**OpenAIService.php** (API Integration)
```php
public function chat(array $messages, array $options = [])

// Makes actual API call
// Returns consistent format:
[
    'success' => true,
    'content' => 'response',
    'model' => 'gpt-4o-mini',
    'tokens' => 25,
]
```

### Routes (`routes/web.php`)

```php
// All protected by auth middleware
Route::middleware('auth')->group(function () {
    Route::get('/', 'index');           // Dashboard
    Route::post('/create', 'create');   // New chat
    Route::get('/chat/{conversation}', 'show');
    Route::post('/chat/{conversation}/send', 'sendMessage');
    Route::delete('/chat/{conversation}', 'delete');
});
```

---

## Development Workflow

### Starting Development
```bash
# Terminal 1: Frontend development server (auto-reloads CSS/JS)
npm run dev

# Terminal 2: Laravel development server
php artisan serve

# Open browser
http://localhost:8000
```

### File Changes & Reloading

**If you edit:**
- `.blade.php` files → Page auto-reloads (Vite)
- `.css` files → Styles auto-update (HMR)
- `.js` files → Scripts hot-reload (HMR)
- `.php` files → Manual browser refresh needed

### Database Changes
```bash
# After modifying migration file:
php artisan migrate

# To rollback last batch:
php artisan migrate:rollback

# Fresh database:
php artisan migrate:fresh
```

### Clearing Caches
```bash
# If changes aren't reflected:
php artisan config:cache
php artisan cache:clear
php artisan view:clear
php artisan route:cache
```

---

## Adding Features

### Feature 1: Add New AI Model

**Step 1**: Create Service (`app/Services/YourModelService.php`)
```php
<?php
namespace App\Services;

use GuzzleHttp\Client;

class YourModelService {
    private Client $client;
    private string $apiKey;

    public function __construct() {
        $this->client = new Client();
        $this->apiKey = config('services.yourmodel.api_key');
    }

    public function chat(array $messages, array $options = []): array {
        try {
            $response = $this->client->post('https://api.example.com/chat', [
                'headers' => ['Authorization' => 'Bearer ' . $this->apiKey],
                'json' => ['messages' => $messages],
            ]);

            $data = json_decode($response->getBody(), true);

            return [
                'success' => true,
                'content' => $data['response'],
                'model' => 'your-model',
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
```

**Step 2**: Update `app/Services/AIService.php`
```php
// Add to match statement:
'your-model' => $this->yourModel->chat($messages),

// Add to available models:
[
    'id' => 'your-model',
    'name' => 'Your Model',
    'provider' => 'Provider Name',
    'description' => 'Description',
    'icon' => '🎯',
],
```

**Step 3**: Update Configuration
```php
// config/services.php
'yourmodel' => [
    'api_key' => env('YOURMODEL_API_KEY'),
],
```

**Step 4**: Update `.env`
```env
YOURMODEL_API_KEY=your-api-key-here
```

**Step 5**: Test
- Model appears in dropdown
- Can send messages
- Responses display correctly

### Feature 2: Add Conversation Tags/Categories

**Step 1**: Create Migration
```php
Schema::table('conversations', function (Blueprint $table) {
    $table->string('category')->default('general');
    $table->json('tags')->nullable();
});
```

**Step 2**: Update Model
```php
// In Conversation.php
protected $fillable = [..., 'category', 'tags'];

protected $casts = [
    'tags' => 'json',
];
```

**Step 3**: Update Controller
```php
// In ChatController.php
$validated = $request->validate([
    'title' => 'required|string',
    'category' => 'string|in:general,work,personal',
    'tags' => 'json',
]);
```

**Step 4**: Update View
```blade
<!-- In chat/show.blade.php -->
<div class="mb-3">
    <span class="badge">{{ $conversation->category }}</span>
    @foreach($conversation->tags ?? [] as $tag)
        <span class="badge-secondary">#{{ $tag }}</span>
    @endforeach
</div>
```

### Feature 3: Add Message Search

**Step 1**: Create Search Service
```php
// app/Services/SearchService.php
namespace App\Services;

use App\Models\Message;

class SearchService {
    public function search(int $userId, string $query): array {
        return Message::whereHas('conversation', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('content', 'like', "%{$query}%")
        ->with('conversation')
        ->limit(20)
        ->get()
        ->toArray();
    }
}
```

**Step 2**: Add Route
```php
Route::get('/search', [ChatController::class, 'search'])->name('chat.search');
```

**Step 3**: Add Method to Controller
```php
public function search(Request $request) {
    $results = app(SearchService::class)
        ->search(auth()->id(), $request->q);
    return response()->json($results);
}
```

---

## Debugging

### Enable Debug Mode
```env
APP_DEBUG=true  # Show detailed errors
```

### View Logs
```bash
# Real-time log watching
tail -f storage/logs/laravel.log

# Or in VS Code
Ctrl+Shift+P → "Tail File"
```

### Database Debugging

```php
// In controllers/services, use:
\Log::debug('Message content', ['data' => $variable]);

// Check generated SQL:
DB::enableQueryLog();
// ... your code ...
\Log::debug('Queries', DB::getQueryLog());
```

### JavaScript Debugging

```javascript
// In browser console (F12)
console.log('Message:', message);
console.table(data);
console.error('Error:', error);

// Alpine.js debugger
Alpine.Alpine.watch('selectedModel', (value) => {
    console.log('Model changed:', value);
});
```

### API Debugging

Test APIs before implementing:
```bash
# OpenAI
curl -X POST https://api.openai.com/v1/chat/completions \
  -H "Authorization: Bearer $OPENAI_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "model": "gpt-4o-mini",
    "messages": [{"role": "user", "content": "test"}]
  }' | json_pp

# Or in PHP:
$client = new \GuzzleHttp\Client();
$response = $client->get('https://api.example.com/test');
echo $response->getBody();
```

### Common Issues & Solutions

| Issue | Cause | Solution |
|-------|-------|----------|
| "API Key invalid" | Wrong key in .env | Verify key matches provider |
| Messages not saving | Database issue | Run `php artisan migrate` |
| Styles not applied | Vite not running | Run `npm run dev` |
| CSRF error | Token mismatch | Clear config: `php artisan config:cache` |
| 500 error | PHP error | Check `storage/logs/laravel.log` |

---

## Deployment

### Pre-Deployment Checklist
- [ ] All tests pass
- [ ] No debug statements in code
- [ ] `.env` configured properly
- [ ] Database migrations ready
- [ ] Assets built: `npm run build`
- [ ] Logs configured
- [ ] Backups created

### Build for Production
```bash
# Build frontend assets
npm run build

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Set correct permissions
chmod -R 755 storage bootstrap/cache
```

### Environment Setup
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your-host
DB_DATABASE=your-db
DB_USERNAME=your-user
DB_PASSWORD=your-pass

# Disable verbose logging in production
LOG_LEVEL=warning
```

### Deployment Platforms

**Laravel Forge**
- Easiest for Laravel apps
- One-click deployments
- Auto SSL certificates

**DigitalOcean**
- Install PHP, Node, MySQL
- Use App Platform for managed hosting
- Affordable and scalable

**Heroku**
- Platform as a service
- Automatic scaling
- Built-in databases

**Shared Hosting**
- Cheapest option
- Limited control
- Upload via FTP/SFTP

---

## Testing

### Run Application Tests
```bash
# If you add tests:
php artisan test

# Test specific file:
php artisan test --filter ChatControllerTest
```

### Manual Testing Checklist
- [ ] Can register account
- [ ] Can login
- [ ] Can create new chat
- [ ] Can send message to GPT-4o
- [ ] Can switch models
- [ ] Can send message to Gemini
- [ ] Can send message to Hugging Face
- [ ] Messages display correctly
- [ ] Can delete conversation
- [ ] Can logout
- [ ] UI responsive on mobile

---

## Performance Tips

### Backend Optimization
```php
// Use pagination for message history
$messages = $conversation->messages()
    ->paginate(20);

// Cache conversation list
$conversations = Cache::remember(
    'conversations_' . auth()->id(),
    60,
    fn () => auth()->user()->conversations()->get()
);

// Optimize database queries
$messages = $conversation->messages()
    ->select('id', 'role', 'content', 'created_at')
    ->orderBy('created_at', 'desc')
    ->limit(50)
    ->get();
```

### Frontend Optimization
```javascript
// Debounce search
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Lazy load images
<img loading="lazy" src="...">

// Use CSS containment
.message { contain: content; }
```

---

## Best Practices

### Code Organization
✅ Keep controllers thin
✅ Put business logic in services
✅ Use models for database interactions
✅ Follow Laravel conventions
✅ Name functions clearly

### Security
✅ Validate all user input
✅ Use parameterized queries (ORM)
✅ Protect API keys in environment
✅ Use HTTPS in production
✅ Implement rate limiting

### Error Handling
✅ Don't expose sensitive info
✅ Log errors for debugging
✅ Show user-friendly messages
✅ Handle API timeouts gracefully
✅ Implement retry logic

### Documentation
✅ Comment complex logic
✅ Keep README up to date
✅ Document new API integrations
✅ Add inline code explanations
✅ Maintain changelog

---

## Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [Alpine.js](https://alpinejs.dev)
- [Vite Documentation](https://vitejs.dev)
- [Guzzle HTTP Client](https://docs.guzzlephp.org)

---

**Happy Development! 🚀**

*For specific implementation questions, check the code comments and API documentation.*
