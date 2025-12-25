# Project Structure Overview

```
ai-chat-app/
│
├── 📁 app/                                    # Application code
│   ├── 📁 Http/
│   │   ├── 📁 Controllers/
│   │   │   └── ChatController.php            # Main chat controller
│   │   └── 📁 Middleware/
│   │       └── VerifyCsrfToken.php          # CSRF protection
│   │
│   ├── 📁 Models/
│   │   ├── User.php                          # User model (auth)
│   │   ├── Conversation.php                  # Chat conversation model
│   │   └── Message.php                       # Chat message model
│   │
│   ├── 📁 Services/
│   │   ├── AIService.php                     # Main AI service coordinator
│   │   ├── OpenAIService.php                 # OpenAI (GPT-4o Mini) integration
│   │   ├── HuggingFaceService.php            # Hugging Face integration
│   │   └── GeminiService.php                 # Google Gemini integration
│   │
│   └── 📁 Policies/
│       └── ConversationPolicy.php            # Authorization policies
│
├── 📁 bootstrap/
│   └── app.php                               # Bootstrap application
│
├── 📁 config/                                # Configuration files
│   ├── app.php                               # App configuration
│   ├── cache.php                             # Cache configuration
│   ├── database.php                          # Database configuration
│   ├── logging.php                           # Logging configuration
│   ├── queue.php                             # Queue configuration
│   ├── services.php                          # AI services configuration
│   └── session.php                           # Session configuration
│
├── 📁 database/
│   ├── 📁 migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_conversations_table.php
│   │   └── 0001_01_01_000002_create_messages_table.php
│   └── database.sqlite                       # SQLite database (dev)
│
├── 📁 public/                                # Web root
│   ├── index.html
│   └── 📁 css/                              # Built CSS (generated)
│       └── app.css
│
├── 📁 resources/
│   ├── 📁 css/
│   │   └── app.css                          # Tailwind CSS source
│   │
│   ├── 📁 js/
│   │   └── app.js                           # Alpine.js main file
│   │
│   └── 📁 views/
│       ├── 📁 layouts/
│       │   └── app.blade.php                # Main layout (sidebar + content)
│       │
│       ├── 📁 chat/
│       │   ├── index.blade.php              # Dashboard/home
│       │   └── show.blade.php               # Chat interface
│       │
│       ├── 📁 auth/
│       │   ├── login.blade.php              # Login page
│       │   ├── register.blade.php           # Registration page
│       │   └── forgot-password.blade.php    # Password reset
│       │
│       └── 📁 components/
│           └── (Blade components)
│
├── 📁 routes/
│   ├── web.php                              # Web routes
│   └── auth.php                             # Auth routes
│
├── 📁 storage/
│   ├── 📁 logs/
│   │   └── laravel.log                      # Application logs
│   └── 📁 framework/
│       ├── 📁 cache/
│       ├── 📁 sessions/
│       └── 📁 views/
│
├── 📁 tests/                                # Test files
│   ├── 📁 Feature/
│   └── 📁 Unit/
│
├── 📄 .env                                  # Environment variables (DO NOT COMMIT)
├── 📄 .env.example                          # Example environment file
├── 📄 .gitignore                            # Git ignore rules
├── 📄 .editorconfig                         # Editor config
│
├── 📄 artisan                               # Laravel CLI
├── 📄 composer.json                         # PHP dependencies
├── 📄 composer.lock                         # Locked dependencies
├── 📄 package.json                          # Node dependencies
├── 📄 package-lock.json                     # Locked Node dependencies
│
├── 📄 Makefile                              # Make commands
├── 📄 vite.config.js                        # Vite build config
├── 📄 tailwind.config.js                    # Tailwind CSS config
├── 📄 postcss.config.js                     # PostCSS config
│
├── 📄 README.md                             # Main documentation
├── 📄 SETUP.md                              # Setup guide
├── 📄 USAGE_GUIDE.md                        # Usage guide
├── 📄 API_DOCS.md                           # API documentation
└── 📄 FILE_STRUCTURE.md                     # This file
```

## File Descriptions

### Core Application Files

#### `app/Http/Controllers/ChatController.php`
Handles all chat-related requests:
- `index()` - Show dashboard
- `create()` - Create new conversation
- `show()` - Display conversation
- `sendMessage()` - Process user message
- `delete()` - Delete conversation
- `models()` - Return available models

#### `app/Models/User.php`
User model with:
- Authentication (password hashing)
- Relationship to conversations
- User profile fields

#### `app/Models/Conversation.php`
Chat conversation model with:
- Relationship to user
- Relationship to messages
- Timestamps

#### `app/Models/Message.php`
Chat message model with:
- Role (user/assistant)
- Content storage
- Model tracking
- Token counting

#### `app/Services/AIService.php`
Main service that:
- Coordinates between different AI services
- Saves messages to database
- Returns structured responses
- Lists available models

#### `app/Services/OpenAIService.php`
OpenAI API integration:
- Chat completions
- Image generation
- Token usage tracking

#### `app/Services/HuggingFaceService.php`
Hugging Face API integration:
- Featherless AI model support
- Chat completions
- Streaming support

#### `app/Services/GeminiService.php`
Google Gemini API integration:
- Gemini 2.5 Flash model
- Advanced reasoning
- Structured responses

### Configuration Files

#### `config/services.php`
API credentials and model configuration:
- OpenAI settings
- Hugging Face settings
- Gemini settings
- Fireworks settings (optional)

#### `config/database.php`
Database driver configuration:
- SQLite (development)
- MySQL (production)
- Connection pooling

#### `config/app.php`
Application settings:
- App name
- Environment
- Timezone
- Locale

### View Files

#### `resources/views/layouts/app.blade.php`
Main layout with:
- Sidebar navigation
- Conversation list
- User menu
- Responsive design

#### `resources/views/chat/index.blade.php`
Dashboard displaying:
- Available models
- Recent conversations
- Quick start button

#### `resources/views/chat/show.blade.php`
Chat interface with:
- Message display
- Input form
- Model selector
- Alpine.js interactivity

### Styling & Building

#### `tailwind.config.js`
Tailwind configuration:
- Color scheme
- Custom animations
- Dark theme setup

#### `vite.config.js`
Vite build tool config:
- Asset bundling
- Hot reload setup
- Optimization

#### `resources/css/app.css`
Custom styles:
- Tailwind directives
- Custom classes
- Animations

### Database

#### Migrations
Define database schema:
- Users table
- Conversations table
- Messages table

#### Relationships
- User → hasMany Conversations
- Conversation → hasMany Messages
- Conversation → belongsTo User
- Message → belongsTo Conversation

### Documentation

#### `README.md`
Complete project overview and features

#### `SETUP.md`
Installation and configuration guide

#### `USAGE_GUIDE.md`
How to use the application

#### `API_DOCS.md`
API endpoints reference

## Key Flows

### User Registration Flow
```
Register Page → Validation → Hash Password → Save User → Login → Dashboard
```

### Chat Flow
```
New Chat → Create Conversation → Select Model → Type Message → 
Send Request → Call AI Service → Save to DB → Return Response → Display
```

### Model Selection Flow
```
Select Model Dropdown → Update State → Send with Next Message → 
Service Routes to Correct Handler → Execute → Save Model Used
```

### Message Display Flow
```
Message in DB → Load with Conversation → Alpine.js → Format → Animate → 
Display in Chat → Auto-scroll
```

## Dependencies

### PHP (Composer)
- laravel/framework - Web framework
- guzzlehttp/guzzle - HTTP client
- laravel/tinker - Interactive shell

### JavaScript (NPM)
- tailwindcss - CSS framework
- vite - Build tool
- alpinejs - Lightweight JS framework
- axios - HTTP client (optional)

## Environment Setup

Required .env variables:
```
APP_NAME
APP_ENV
APP_DEBUG
APP_KEY
DB_CONNECTION
DB_DATABASE
OPENAI_API_KEY
HUGGINGFACE_API_KEY
GEMINI_API_KEY
```

## Build Process

```
npm run dev/build
  ↓
Vite bundles assets
  ↓
Tailwind processes CSS
  ↓
JS is minified
  ↓
Output to public/
  ↓
Laravel serves files
```

## Database Schema

```
users
├── id (primary)
├── name
├── email (unique)
├── password
└── timestamps

conversations
├── id (primary)
├── user_id (foreign)
├── title
├── model
└── timestamps

messages
├── id (primary)
├── conversation_id (foreign)
├── role (user/assistant)
├── content
├── model_used
├── tokens_used
└── timestamps
```

## Authentication Flow

```
1. User registers/logs in
2. Password hashed with bcrypt
3. Session created
4. CSRF token generated
5. Middleware checks auth on each request
6. Policies authorize resource access
7. User can logout
```

## File Permissions

Important permissions:
```
storage/ - 775 (writable by web server)
bootstrap/cache/ - 775 (writable by web server)
database/ - 775 (for SQLite database)
```

## Common File Edits

### Add New AI Model
1. Create `app/Services/NewModelService.php`
2. Add to `AIService.php`
3. Update `ChatController@models()`
4. Add config to `services.php`

### Customize UI
1. Edit `resources/views/chat/show.blade.php`
2. Update `resources/css/app.css`
3. Modify `tailwind.config.js`
4. Run `npm run dev`

### Change Database
1. Update `config/database.php`
2. Update `.env` DB_* variables
3. Run migrations
4. Update `.gitignore` for new DB file

---

Last Updated: December 23, 2025
Laravel Version: 11.x
PHP Version: 8.1+
