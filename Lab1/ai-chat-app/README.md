# 🤖 AI Chat Hub - Multi-Model Chat Application

A full-featured web application for interacting with multiple AI models (GPT-4o Mini, Hugging Face, Google Gemini) built with Laravel and Tailwind CSS.

## ✨ Features

- **Multi-Model Support**: Switch between GPT-4o Mini, Hugging Face, and Google Gemini
- **Conversation Management**: Create, save, and manage multiple conversations
- **Real-time Chat Interface**: Alpine.js powered interactive chat UI
- **Beautiful Design**: Dark theme with Tailwind CSS
- **User Authentication**: Secure user registration and login
- **Message History**: All messages are saved and retrievable
- **Model Information**: View details about each AI model
- **Token Tracking**: See token usage for each message
- **Responsive Design**: Works on desktop and mobile devices

## 🏗️ Architecture

### Tech Stack
- **Backend**: Laravel 11 (PHP 8.1+)
- **Frontend**: Alpine.js + Tailwind CSS
- **Build Tool**: Vite
- **Database**: SQLite (dev), MySQL (production)
- **Package Manager**: Composer + NPM

### Directory Structure

```
ai-chat-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── ChatController.php       # Main chat logic
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php                     # User model
│   │   ├── Conversation.php             # Chat conversation
│   │   └── Message.php                  # Chat messages
│   ├── Services/
│   │   ├── AIService.php               # Main AI service
│   │   ├── OpenAIService.php           # OpenAI integration
│   │   ├── HuggingFaceService.php      # Hugging Face integration
│   │   └── GeminiService.php           # Google Gemini integration
│   └── Policies/
│       └── ConversationPolicy.php       # Authorization
├── bootstrap/
│   └── app.php                          # App configuration
├── config/
│   ├── app.php
│   ├── database.php
│   ├── services.php                     # API keys config
│   └── ...
├── database/
│   └── migrations/                      # Database schemas
├── resources/
│   ├── css/
│   │   └── app.css                      # Tailwind CSS
│   ├── js/
│   │   └── app.js                       # Alpine.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php           # Main layout
│       └── chat/
│           ├── index.blade.php         # Dashboard
│           └── show.blade.php          # Chat interface
├── routes/
│   └── web.php                          # Web routes
├── storage/
│   └── logs/                            # Application logs
├── .env                                 # Environment variables
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── README.md
```

## 🚀 Quick Start

### Prerequisites
```bash
PHP 8.1+
Node.js 18+
Composer
npm or yarn
```

### Installation

1. **Clone or navigate to project**
```bash
cd ai-chat-app
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Add API keys to .env**
```env
OPENAI_API_KEY=sk-proj-your-key
HUGGINGFACE_API_KEY=hf_your-token
GEMINI_API_KEY=your-gemini-key
FIREWORKS_API_KEY=your-fireworks-key
```

5. **Setup database**
```bash
touch database/database.sqlite
php artisan migrate
```

6. **Build assets**
```bash
npm run build
# or for development
npm run dev
```

7. **Start server**
```bash
php artisan serve
```

Visit `http://localhost:8000`

## 📚 API Documentation

### Endpoints

#### GET `/`
Dashboard with conversation list and available models
- **Auth**: Required
- **Response**: Blade view with conversations

#### POST `/create`
Create new conversation
- **Auth**: Required
- **Response**: Redirect to new conversation

#### GET `/chat/{conversation}`
View conversation and messages
- **Auth**: Required
- **Parameters**: `conversation` - Conversation ID
- **Response**: Blade view with chat interface

#### POST `/chat/{conversation}/send`
Send message to AI model
- **Auth**: Required
- **Parameters**: 
  - `conversation` - Conversation ID
- **Request Body**:
```json
{
  "message": "Hello, how are you?",
  "model": "gpt-4o-mini"
}
```
- **Response**:
```json
{
  "success": true,
  "message": {
    "id": 1,
    "role": "assistant",
    "content": "I'm doing great, thank you for asking!",
    "created_at": "2025-12-23T10:30:00Z"
  }
}
```

#### DELETE `/chat/{conversation}`
Delete conversation and all messages
- **Auth**: Required
- **Parameters**: `conversation` - Conversation ID
- **Response**: Redirect to dashboard

#### GET `/api/models`
Get available AI models
- **Auth**: Required
- **Response**:
```json
[
  {
    "id": "gpt-4o-mini",
    "name": "GPT-4o Mini",
    "provider": "OpenAI",
    "description": "Fast and efficient model from OpenAI",
    "icon": "🤖"
  },
  {
    "id": "huggingface",
    "name": "Hugging Face",
    "provider": "Hugging Face",
    "description": "QRWKV-72B by Featherless AI",
    "icon": "🤗"
  },
  {
    "id": "gemini",
    "name": "Gemini",
    "provider": "Google",
    "description": "Advanced model by Google",
    "icon": "✨"
  }
]
```

## 🔐 Authentication

The app uses Laravel's built-in authentication system. Users can:
- Register new accounts
- Login with email and password
- Logout

All chat routes are protected and require authentication.

## 🎯 Models

### User
```php
- id: integer
- name: string
- email: string (unique)
- email_verified_at: datetime
- password: string (hashed)
- remember_token: string
- created_at: timestamp
- updated_at: timestamp
- Relationships:
  - hasMany(Conversation)
```

### Conversation
```php
- id: integer
- user_id: integer (foreign)
- title: string
- description: text (nullable)
- model: string (default: 'gpt-4o-mini')
- created_at: timestamp
- updated_at: timestamp
- Relationships:
  - belongsTo(User)
  - hasMany(Message)
```

### Message
```php
- id: integer
- conversation_id: integer (foreign)
- role: string ('user' or 'assistant')
- content: longText
- model_used: string (nullable)
- tokens_used: integer (default: 0)
- created_at: timestamp
- updated_at: timestamp
- Relationships:
  - belongsTo(Conversation)
```

## 🤖 AI Services

### OpenAI Service
Handles GPT-4o Mini requests
```php
OpenAIService::chat(messages, options)
OpenAIService::generateImage(prompt, options)
```

### Hugging Face Service
Handles Hugging Face model requests
```php
HuggingFaceService::chat(messages, options)
```

### Gemini Service
Handles Google Gemini requests
```php
GeminiService::chat(messages, options)
```

### AI Service
Main service coordinating all AI models
```php
AIService::sendMessage(conversation, message, model)
AIService::getAvailableModels()
```

## 🎨 Frontend

### Views
- `resources/views/layouts/app.blade.php` - Main layout with sidebar
- `resources/views/chat/index.blade.php` - Dashboard
- `resources/views/chat/show.blade.php` - Chat interface

### Styling
- Tailwind CSS for utility-first styling
- Dark theme with custom color variables
- Responsive design with mobile support
- Smooth animations and transitions

### JavaScript
- Alpine.js for interactivity
- Real-time message updates
- Auto-scrolling chat
- Message formatting (bold, italic, code)

## 🔧 Configuration

All AI model APIs are configured in `config/services.php`:

```php
return [
    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],
    'huggingface' => [
        'api_key' => env('HUGGINGFACE_API_KEY'),
        'model' => env('HUGGINGFACE_MODEL'),
    ],
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
    ],
];
```

## 🛠️ Development

### Commands

```bash
# Start development server with hot reload
npm run dev

# Build for production
npm run build

# Start Laravel server
php artisan serve

# Run database migrations
php artisan migrate

# Reset database
php artisan migrate:refresh

# Clear cache
php artisan cache:clear

# Tinker shell for quick testing
php artisan tinker
```

### Testing

Add tests in `tests/` directory and run:
```bash
php artisan test
```

## 📦 Dependencies

### Composer (PHP)
- laravel/framework ^11.0
- guzzlehttp/guzzle ^7.5 (for HTTP requests)
- laravel/tinker ^2.8

### NPM (JavaScript)
- tailwindcss ^3.4.0
- vite ^5.0.0
- alpinejs ^3.13.0
- axios ^1.6.2

## 🚀 Deployment

### Production Setup

1. Update `.env` for production
```env
APP_DEBUG=false
APP_ENV=production
```

2. Build assets
```bash
npm run build
```

3. Run migrations
```bash
php artisan migrate --force
```

4. Set proper permissions
```bash
chmod -R 775 storage bootstrap/cache
```

5. Configure web server (Nginx recommended)

### Environment Variables
- `APP_KEY` - Application encryption key (auto-generated)
- `APP_ENV` - Environment (production/local)
- `APP_DEBUG` - Debug mode (false for production)
- `DB_CONNECTION` - Database type (sqlite/mysql)
- `DB_DATABASE` - Database name/path
- `CACHE_DRIVER` - Cache driver (file/redis)
- `QUEUE_CONNECTION` - Queue driver (sync/redis)
- `SESSION_DRIVER` - Session driver (file/database)

## 🔒 Security

- CSRF protection on all forms
- Password hashing with bcrypt
- API keys in environment variables only
- Authorization policies for data access
- Input validation and sanitization
- XSS protection

## 🐛 Troubleshooting

### Error: ENOENT: no such file or directory, open 'public/hot'
```bash
mkdir -p public
npm run dev
```

### Database migration errors
```bash
php artisan migrate:fresh
php artisan migrate
```

### Cache/Config issues
```bash
php artisan config:clear
php artisan cache:clear
```

### Node modules issues
```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

## 📝 License

Open source - MIT License

## 🤝 Contributing

1. Fork the repository
2. Create feature branch
3. Make changes
4. Submit pull request

## 📧 Support

For issues or questions, please open an issue on GitHub.

## 🎓 Learning Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Alpine.js Documentation](https://alpinejs.dev)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [OpenAI API Reference](https://platform.openai.com/docs/api-reference)
- [Hugging Face API](https://huggingface.co/docs)
- [Google Gemini API](https://ai.google.dev/api)

---

Built with ❤️ for AI enthusiasts and developers.
