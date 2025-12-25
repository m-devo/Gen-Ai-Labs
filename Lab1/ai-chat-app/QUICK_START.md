# Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Prerequisites
- PHP 8.1+
- Node.js 18+
- Composer
- A terminal/command prompt

### Step 1: Setup (2 minutes)
```bash
cd ai-chat-app

# Linux/Mac
chmod +x setup.sh && ./setup.sh

# Windows
setup.bat
```

### Step 2: Add API Keys (1 minute)
Edit `.env` file and add your API keys:

```env
OPENAI_API_KEY=sk-proj-your-key-here
GEMINI_API_KEY=your-gemini-key-here
HUGGINGFACE_API_KEY=your-hf-token-here
```

**Get Free API Keys:**
- OpenAI: https://platform.openai.com/api-keys
- Gemini: https://aistudio.google.com/u/3/api-keys
- Hugging Face: https://huggingface.co/settings/tokens

### Step 3: Start Development (2 minutes)

**Terminal 1 - Build frontend:**
```bash
npm run dev
```

**Terminal 2 - Start Laravel:**
```bash
php artisan serve
```

### Step 4: Open in Browser
Visit: **http://localhost:8000**

Register → Login → Start Chatting! 🎉

---

## 📱 Common Tasks

### Create New Chat
Click "+ New Chat" button in sidebar

### Switch AI Models
Use dropdown in message input area:
- 🤖 GPT-4o Mini (OpenAI)
- ✨ Gemini (Google)
- 🤗 Hugging Face

### Delete Conversation
Click "Delete" button in chat header

### Change API Keys
Edit `.env` file and run:
```bash
php artisan config:cache
```

### Reset Database
```bash
php artisan migrate:fresh
```

### Build for Production
```bash
npm run build
```

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| "npm not found" | Install Node.js from nodejs.org |
| "php not found" | Install PHP or add to PATH |
| "API Key Invalid" | Verify key in .env matches provider |
| "Database error" | Run `php artisan migrate` |
| "Assets not loading" | Run `npm run dev` in separate terminal |
| "CSRF token error" | Run `php artisan config:cache` |

---

## 📁 Project Structure

```
ai-chat-app/
├── app/
│   ├── Http/Controllers/ChatController.php
│   ├── Models/
│   ├── Services/      ← AI Integration
│   └── ...
├── resources/
│   ├── views/         ← UI Templates
│   ├── css/
│   └── js/
├── routes/web.php     ← URL Routes
├── .env               ← API Keys Here
└── ...
```

---

## 🎯 Features

✅ Chat with multiple AI models
✅ Save conversation history
✅ Switch models mid-conversation
✅ Real-time message updates
✅ User authentication
✅ Token usage tracking
✅ Beautiful dark theme

---

## 🔗 Important Links

| Resource | URL |
|----------|-----|
| Laravel Docs | https://laravel.com/docs |
| Tailwind CSS | https://tailwindcss.com |
| Alpine.js | https://alpinejs.dev |
| OpenAI API | https://platform.openai.com/api-keys |
| Gemini API | https://aistudio.google.com |
| HF Hub | https://huggingface.co/settings/tokens |

---

## 💡 Tips

- **Local Testing**: Use cURL to test APIs before integrating
- **Development**: Keep two terminals open (one for npm, one for artisan)
- **API Limits**: Monitor your API usage in provider dashboards
- **Errors**: Check browser console and Laravel logs for debugging
- **Performance**: Consider caching conversation summaries for long chats

---

## 📚 Full Documentation

- **Installation**: See `INSTALLATION.md`
- **API Integration**: See `API_INTEGRATION.md`
- **Architecture**: See `README.md`

---

## 🆘 Need Help?

1. Check error messages in browser console (F12)
2. Check Laravel logs in `storage/logs/laravel.log`
3. Verify API keys in `.env`
4. Try clearing cache: `php artisan config:cache`
5. Check official docs for each API provider

---

## 🎓 Learning Path

1. **Understand the basics** → Read README.md
2. **Setup the project** → Follow installation steps
3. **Explore the code** → Look at ChatController.php
4. **Customize** → Modify views and styles
5. **Deploy** → Follow deployment guide

---

Happy Coding! 🚀

*For detailed information, see the main documentation files.*
