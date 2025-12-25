// Dark theme login page
@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-primary">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-accent mb-2">🤖 AI Chat Hub</h1>
            <p class="text-gray-400">Sign in to your account</p>
        </div>

        <!-- Card -->
        <div class="bg-secondary rounded-lg border border-gray-700 p-8">
            <!-- Session Status -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-900 bg-opacity-20 border border-red-500 rounded-lg">
                    <div class="text-red-400 text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                        Email Address
                    </label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        class="input-field @error('email') border-red-500 @enderror"
                        required 
                        autofocus
                    >
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                        Password
                    </label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password"
                        class="input-field @error('password') border-red-500 @enderror"
                        required
                    >
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        name="remember"
                        class="w-4 h-4 rounded bg-secondary border-gray-600 accent-accent"
                    >
                    <label for="remember_me" class="ml-2 text-sm text-gray-400">
                        Remember me
                    </label>
                </div>

                <!-- Sign In Button -->
                <button type="submit" class="btn-primary w-full text-center font-semibold">
                    Sign In
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-1 border-t border-gray-700"></div>
                <span class="px-3 text-sm text-gray-500">or</span>
                <div class="flex-1 border-t border-gray-700"></div>
            </div>

            <!-- Register Link -->
            <p class="text-center text-sm text-gray-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-accent hover:underline font-medium">
                    Sign up
                </a>
            </p>
        </div>

        <!-- Features -->
        <div class="mt-8 grid grid-cols-3 gap-4">
            <div class="text-center p-4 bg-secondary bg-opacity-50 rounded-lg">
                <div class="text-2xl mb-2">🤖</div>
                <p class="text-xs text-gray-400">Multiple Models</p>
            </div>
            <div class="text-center p-4 bg-secondary bg-opacity-50 rounded-lg">
                <div class="text-2xl mb-2">💬</div>
                <p class="text-xs text-gray-400">Real Conversations</p>
            </div>
            <div class="text-center p-4 bg-secondary bg-opacity-50 rounded-lg">
                <div class="text-2xl mb-2">⚡</div>
                <p class="text-xs text-gray-400">Super Fast</p>
            </div>
        </div>
    </div>
</div>
@endsection
