@echo off
REM AI Chat App Setup Script for Windows

echo 🚀 Setting up AI Chat Hub...
echo.

echo ✓ Checking PHP installation...
php -v

echo ✓ Checking Node installation...
node -v

echo.
echo ✓ Installing Composer dependencies...
composer install

echo.
echo ✓ Installing NPM dependencies...
npm install

echo.
echo ✓ Creating .env file...
if not exist .env (
    copy .env.example .env
    echo   Created .env file from .env.example
) else (
    echo   .env file already exists
)

echo.
echo ✓ Generating application key...
php artisan key:generate

echo.
echo ✓ Creating SQLite database...
if not exist database\database.sqlite (
    type nul > database\database.sqlite
)

echo.
echo ✓ Running database migrations...
php artisan migrate

echo.
echo ✅ Setup complete!
echo.
echo 📝 Next steps:
echo 1. Edit .env file with your API keys:
echo    - OPENAI_API_KEY
echo    - GEMINI_API_KEY
echo    - HUGGINGFACE_API_KEY
echo.
echo 2. Start the development server:
echo    Terminal 1: npm run dev
echo    Terminal 2: php artisan serve
echo.
echo 3. Open http://localhost:8000 in your browser
echo.
pause
