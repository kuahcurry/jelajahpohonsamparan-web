@extends('layouts.app')

@section('title', 'Unlock Memory')

@push('styles')
<style>
    .unlock-bg {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 25%, #ea580c 50%, #9ca3af 75%, #6b7280 100%);
        position: relative;
        overflow: hidden;
    }
    
    .unlock-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 30% 40%, rgba(251, 146, 60, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 70% 70%, rgba(156, 163, 175, 0.3) 0%, transparent 50%);
        animation: pulse 3s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    .lock-icon {
        animation: shake 2s ease-in-out infinite;
    }
    
    @keyframes shake {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-5deg); }
        75% { transform: rotate(5deg); }
    }
</style>
@endpush

@section('content')
<div class="unlock-bg min-h-screen flex items-center justify-center px-4 py-16 relative">
    <div class="max-w-md w-full relative z-10">
        <!-- Back Button -->
        <div class="mb-6 text-center">
            <a href="{{ route('notes.timeline') }}" class="inline-flex items-center text-white hover:text-white/80 font-semibold transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Timeline
            </a>
        </div>

        <!-- Unlock Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-4 border-orange-200">
            <div class="text-center mb-6">
                <div class="lock-icon text-8xl mb-4">🔐</div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $note->title }}</h2>
                <p class="text-gray-600">This memory is protected</p>
            </div>

            @if(session('error'))
            <div class="mb-6 bg-red-50 border-2 border-red-200 rounded-xl p-4 animate-shake">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-red-700 font-medium">{{ session('error') }}</span>
                </div>
            </div>
            @endif

            <form action="{{ route('note.unlock', $note->id) }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Enter Password to Unlock
                    </label>
                    <input 
                        type="text" 
                        id="password" 
                        name="password" 
                        required
                        autofocus
                        placeholder="Enter the secret password..."
                        class="w-full px-4 py-3 border-2 border-orange-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400 text-lg text-center"
                    />
                    <p class="text-xs text-gray-500 mt-2 text-center">💡 Hint: Check your book for the password...</p>
                </div>

                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-orange-400 to-gray-400 hover:from-orange-500 hover:to-gray-500 text-white font-bold text-lg px-6 py-4 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105"
                >
                    🔓 Unlock Memory
                </button>
            </form>

            <div class="mt-6 text-center">
                <div class="flex justify-center space-x-2 text-2xl">
                    <span class="animate-pulse">🐘</span>
                    <span class="animate-pulse" style="animation-delay: 0.2s">💝</span>
                    <span class="animate-pulse" style="animation-delay: 0.4s">🌻</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

.animate-shake {
    animation: shake 0.5s ease-in-out;
}
</style>
@endsection
