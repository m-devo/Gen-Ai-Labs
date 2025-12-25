@extends('layouts.app')

@section('content')
<div x-data="chatApp()" class="flex-1 flex flex-col">
    <!-- Header -->
    <div class="bg-secondary border-b border-gray-700 px-6 py-3 flex items-center justify-between">
        <div>
            <h3 class="text-lg font-bold">{{ $conversation->title }}</h3>
            <span class="text-xs text-gray-500">{{ $conversation->messages->count() }} messages</span>
        </div>
        <div class="flex gap-2">
            <form action="{{ route('chat.delete', $conversation) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this conversation?')"
                    class="btn-secondary text-red-400 hover:bg-red-900 hover:bg-opacity-20 text-sm py-1 px-3">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Messages Container -->
    <div id="chatMessages" class="flex-1 overflow-y-auto px-4 py-3 space-y-3 bg-gradient-to-b from-primary to-secondary">
        @forelse($conversation->messages as $message)
            <div class="chat-message animate-fade-in {{ $message->role === 'user' ? 'message-user' : 'message-assistant' }} p-3 rounded-lg">
                <div class="flex items-start gap-2 mb-1">
                    <span class="text-lg">
                        {{ $message->role === 'user' ? '👤' : '🤖' }}
                    </span>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-semibold text-sm">
                                {{ $message->role === 'user' ? 'You' : $message->model_used }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ $message->created_at->format('H:i') }}
                            </span>
                        </div>
                        <div class="text-gray-100 leading-relaxed text-sm">
                            {!! nl2br(e($message->content)) !!}
                        </div>
                        @if($message->tokens_used)
                            <div class="text-xs text-gray-500 mt-1">
                                Tokens: {{ $message->tokens_used }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="flex-1 flex items-center justify-center">
                <div class="text-center">
                    <p class="text-2xl mb-2">👋</p>
                    <p class="text-gray-400">Start a conversation by sending a message</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Input Area -->
    <div class="bg-secondary border-t border-gray-700 px-6 py-3">
        <form @submit.prevent="sendMessage()" class="space-y-2">
            <div class="flex gap-2 items-center">
                <select id="modelSelect" x-model="selectedModel" class="input-field 
                px- py-2 text-sm w-36">
                    @foreach($models as $model)
                        <option value="{{ $model['id'] }}">{{ $model['name'] }}</option>
                    @endforeach
                </select>
                <input type="text" x-model="newMessage" @keydown.enter="sendMessage()"
                    placeholder="Type your message..."
                    class="input-field flex-5 px-3 py-2 text-sm"
                    :disabled="isLoading">
                <button type="submit" :disabled="isLoading || !newMessage.trim()"
                    class="btn-primary px-4 py-2 text-sm"
                    @click="sendMessage()">
                    <span x-show="!isLoading">Send</span>
                    <span x-show="isLoading" class="flex items-center gap-1 text-xs">
                        <span class="spinner"></span>
                        Sending
                    </span>
                </button>
            </div>
            @csrf
        </form>
    </div>
</div>

<script>
    function chatApp() {
        return {
            newMessage: '',
            isLoading: false,
            selectedModel: '{{ $conversation->model }}',
            conversationId: {{ $conversation->id }},

            async sendMessage() {
                if (!this.newMessage.trim() || this.isLoading) return;

                this.isLoading = true;
                const message = this.newMessage;
                this.newMessage = '';

                // Add user message to UI immediately
                this.addMessageToUI('user', message, this.selectedModel);

                try {
                    const response = await fetch('{{ route("chat.send-message", $conversation) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            message: message,
                            model: this.selectedModel,
                        }),
                    });

                    const data = await response.json();

                    if (data.success) {
                        this.addMessageToUI('assistant', data.message.content, data.message.model_used);
                    } else {
                        this.addMessageToUI('error', data.error || 'Failed to get response');
                    }
                } catch (error) {
                    this.addMessageToUI('error', error.message);
                } finally {
                    this.isLoading = false;
                }
            },

            addMessageToUI(role, content, model = '') {
                const chatMessages = document.getElementById('chatMessages');
                const messageDiv = document.createElement('div');
                messageDiv.className = `chat-message animate-fade-in p-4 rounded-lg ${
                    role === 'user' ? 'message-user' : role === 'error' ? 'bg-red-900 bg-opacity-20' : 'message-assistant'
                }`;

                const icon = role === 'user' ? '👤' : role === 'error' ? '❌' : '🤖';
                const title = role === 'user' ? 'You' : model || 'Assistant';

                messageDiv.innerHTML = `
                    <div class="flex items-start gap-3 mb-2">
                        <span class="text-lg">${icon}</span>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-semibold">${title}</span>
                                <span class="text-xs text-gray-500">${new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: false })}</span>
                            </div>
                            <div class="text-gray-100 leading-relaxed">
                                ${content.split('\n').join('<br>')}
                            </div>
                        </div>
                    </div>
                `;

                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            },
        };
    }
</script>
@endsection
