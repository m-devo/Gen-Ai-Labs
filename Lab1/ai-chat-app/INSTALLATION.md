# AI Chat Hub - Installation Guide

## System Requirements

Before you begin, ensure you have the following installed:

- **PHP**: 8.1 or higher
  - Check: `php -v`
  - Install: https://www.php.net/downloads

- **Composer**: Latest version
  - Check: `composer -V`
  - Install: https://getcomposer.org/download/

- **Node.js**: 18.0 or higher
  - Check: `node -v`
  - Install: https://nodejs.org/

- **Git**: (Optional, for version control)
  - Check: `git --version`

## Database Setup

### SQLite (Default - Recommended for Development)

The project is configured to use SQLite by default. The database file will be created automatically during setup.

### MySQL/PostgreSQL

To use a different database, modify `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_chat_hub
DB_USERNAME=root
DB_PASSWORD=password
```

Then run migrations:
```bash
php artisan migrate
```

## Quick Start

### Option 1: Automated Setup (Recommended)

**Linux/Mac:**
```bash
chmod +x setup.sh
./setup.sh
```

**Windows:**
```bash
setup.bat
```

### Option 2: Manual Setup

```bash
# Clone or navigate to project directory
cd ai-chat-app

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database
touch database/database.sqlite

# Run migrations
php artisan migrate

# Build frontend assets
npm run build
```

## API Key Configuration

### 1. OpenAI (GPT-4o Mini)

1. Go to https://platform.openai.com/api-keys
2. Create a new API key
3. Add to `.env`:
   ```env
   OPENAI_API_KEY=sk-proj-your-key-here
   OPENAI_MODEL=gpt-4o-mini
   ```

### 2. Google Gemini

1. Go to https://aistudio.google.com/u/3/api-keys
2. Create a new API key
3. Add to `.env`:
   ```env
   GEMINI_API_KEY=your-gemini-key-here
   ```

### 3. Hugging Face

1. Go to https://huggingface.co/settings/tokens
2. Create a new token (with read access)
3. Add to `.env`:
   ```env
   HUGGINGFACE_API_KEY=your-hf-token-here
   HUGGINGFACE_MODEL=featherless-ai/QRWKV-72B:featherless-ai
   ```

### 4. Fireworks (Optional)

1. Go to https://app.fireworks.ai/settings/users/api-keys
2. Create a new API key
3. Add to `.env`:
   ```env
   FIREWORKS_API_KEY=your-fireworks-key-here
   FIREWORKS_MODEL=accounts/fireworks/models/deepseek-v3p2
   ```

## Running the Application

### Development Mode

**Terminal 1 - Vite Dev Server (Hot Reload):**
```bash
npm run dev
```

This watches for changes in your CSS and JavaScript files.

**Terminal 2 - Laravel Development Server:**
```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

### Production Build

```bash
npm run build
```

This minifies CSS and JavaScript for production use.

## Authentication Setup

The application uses Laravel Breeze for authentication. Users must:

1. Register a new account at `/register`
2. Login at `/login`
3. Access the chat interface

> Note: Ensure your `.env` has proper MAIL configuration if you want email verification.

## Troubleshooting

### Issue: "Class 'App\Services\OpenAIService' not found"

**Solution:**
```bash
composer dump-autoload
php artisan clear-cache
```

### Issue: "npm command not found"

**Solution:** Install Node.js from https://nodejs.org/

### Issue: "php command not found"

**Solution:** Add PHP to your system PATH or install from https://www.php.net/downloads

### Issue: Database connection errors

**Solution:**
```bash
# Check database permissions
chmod 777 database
chmod 777 database/database.sqlite

# Or reset database
php artisan migrate:fresh
```

### Issue: Vite assets not loading

**Solution:**
```bash
rm -rf node_modules package-lock.json
npm install
npm run dev
```

### Issue: CSRF token mismatch

**Solution:**
```bash
php artisan config:cache
php artisan cache:clear
```

## File Permissions

On Linux/Mac, ensure proper permissions:

```bash
chmod -R 755 storage bootstrap/cache
chmod -R 777 storage bootstrap/cache
```

## Using with Different PHP Servers

### Using PHP Built-in Server (Default)
```bash
php artisan serve
# Access at http://localhost:8000
```

### Using Apache

1. Point DocumentRoot to the `public` directory
2. Enable mod_rewrite: `a2enmod rewrite`
3. Set proper permissions on storage and bootstrap/cache directories

### Using Nginx

Configure Nginx to serve the `public` directory as root.

## Environment Variables

Create a `.env` file with these essential variables:

```env
APP_NAME="AI Chat Hub"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite

OPENAI_API_KEY=your-key
GEMINI_API_KEY=your-key
HUGGINGFACE_API_KEY=your-key
```

## Database Structure

After running migrations, you'll have these tables:

- **users**: User accounts
- **conversations**: Chat conversations
- **messages**: Individual messages in conversations

## Next Steps

1. ✅ Complete installation
2. ✅ Add API keys
3. ✅ Start development servers
4. ✅ Register a user account
5. ✅ Start chatting!

## Support

For detailed documentation, see the main README.md file.

For issues, check:
- Laravel Documentation: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com/docs
- Alpine.js: https://alpinejs.dev/

---

Happy coding! 🚀
