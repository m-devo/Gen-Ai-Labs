<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chat Hub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-primary text-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-secondary border-r border-gray-700">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-accent">🤖 AI Hub</h1>
                <p class="text-sm text-gray-400 mt-1">Multi-Model Chat Interface</p>
            </div>

            <div class="p-4">
                <form action="{{ route('chat.create') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full btn-primary text-center">
                        + New Chat
                    </button>
                </form>
            </div>

            <!-- Conversations List -->
            <div class="flex-1 overflow-y-auto">
                <div class="px-4 py-2">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">
                        Conversations
                    </h3>
                    @forelse($conversations as $conv)
                        <a href="{{ route('chat.show', $conv) }}"
                            class="block p-3 mb-2 text-sm rounded-lg hover:bg-primary transition-colors border-l-4 {{ request()->route('conversation') && request()->route('conversation')->id === $conv->id ? 'border-accent bg-primary' : 'border-transparent' }}">
                            <div class="font-medium truncate">{{ $conv->title }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                <span class="model-badge">{{ $conv->model }}</span>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 p-3">No conversations yet</p>
                    @endforelse
                </div>
            </div>

            <!-- User Section -->
            <div class="border-t border-gray-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            @yield('content')
        </div>
    </div>
</body>
</html>
