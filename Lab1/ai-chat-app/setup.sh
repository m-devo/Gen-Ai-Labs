#!/bin/bash

# AI Chat App Setup Script

echo "🚀 Setting up AI Chat Hub..."
echo ""

# Check PHP version
echo "✓ Checking PHP installation..."
php -v

# Check Node version
echo "✓ Checking Node installation..."
node -v

# Install Composer dependencies
echo ""
echo "✓ Installing Composer dependencies..."
composer install

# Install NPM dependencies
echo ""
echo "✓ Installing NPM dependencies..."
npm install

# Copy environment file
echo ""
echo "✓ Creating .env file..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "  Created .env file from .env.example"
else
    echo "  .env file already exists"
fi

# Generate app key
echo ""
echo "✓ Generating application key..."
php artisan key:generate

# Create SQLite database
echo ""
echo "✓ Creating SQLite database..."
touch database/database.sqlite

# Run migrations
echo ""
echo "✓ Running database migrations..."
php artisan migrate

echo ""
echo "✅ Setup complete!"
echo ""
echo "📝 Next steps:"
echo "1. Edit .env file with your API keys:"
echo "   - OPENAI_API_KEY"
echo "   - GEMINI_API_KEY"
echo "   - HUGGINGFACE_API_KEY"
echo ""
echo "2. Start the development server:"
echo "   Terminal 1: npm run dev"
echo "   Terminal 2: php artisan serve"
echo ""
echo "3. Open http://localhost:8000 in your browser"
echo ""
