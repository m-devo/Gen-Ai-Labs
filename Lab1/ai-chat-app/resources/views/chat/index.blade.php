@extends('layouts.app')

@section('content')
<div class="flex-1 flex flex-col p-6">
    <div class="text-center py-20">
        <h2 class="text-4xl font-bold mb-4">Welcome to AI Chat Hub</h2>
        <p class="text-gray-400 text-lg mb-8">
            Start a conversation with multiple AI models including GPT-4o Mini, Hugging Face, and Gemini
        </p>
        <form action="{{ route('chat.create') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-primary text-lg px-8 py-3">
                Start New Chat
            </button>
        </form>
    </div>

    <!-- Available Models -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto w-full">
        @foreach($models as $model)
            <div class="bg-secondary p-6 rounded-lg border border-gray-700 hover:border-accent transition-colors">
                <div class="text-4xl mb-3">{{ $model['icon'] }}</div>
                <h3 class="text-xl font-bold mb-1">{{ $model['name'] }}</h3>
                <p class="text-sm text-gray-400 mb-3">{{ $model['provider'] }}</p>
                <p class="text-sm text-gray-500">{{ $model['description'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
