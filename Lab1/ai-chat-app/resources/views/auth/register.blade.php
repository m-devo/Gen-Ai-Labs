@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-primary">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-accent mb-2">🤖 AI Chat Hub</h1>
            <p class="text-gray-400">Create your account</p>
        </div>

        <!-- Card -->
        <div class="bg-secondary rounded-lg border border-gray-700 p-8">
            <!-- Validation Errors -->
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

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                        Full Name
                    </label>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}"
                        class="input-field @error('name') border-red-500 @enderror"
                        required 
                        autofocus
                    >
                </div>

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
                    <p class="text-xs text-gray-500 mt-1">At least 8 characters</p>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">
                        Confirm Password
                    </label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation"
                        class="input-field"
                        required
                    >
                </div>

                <!-- Sign Up Button -->
                <button type="submit" class="btn-primary w-full text-center font-semibold mt-6">
                    Create Account
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-1 border-t border-gray-700"></div>
                <span class="px-3 text-sm text-gray-500">or</span>
                <div class="flex-1 border-t border-gray-700"></div>
            </div>

            <!-- Login Link -->
            <p class="text-center text-sm text-gray-400">
                Already have an account?
                <a href="{{ route('login') }}" class="text-accent hover:underline font-medium">
                    Sign in
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
