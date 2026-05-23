@extends('layouts.app')

@section('title', $note->title)

@push('styles')
<style>
    .note-bg {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 25%, #ea580c 50%, #9ca3af 75%, #6b7280 100%);
        position: relative;
        overflow: hidden;
        min-height: 100vh;
    }
    
    .note-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 20% 50%, rgba(251, 146, 60, 0.2) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(156, 163, 175, 0.2) 0%, transparent 50%);
        animation: pulse 4s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .floating-decoration {
        position: absolute;
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .note-content {
        animation: fadeInUp 0.8s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@section('content')
<div class="note-bg">
    <!-- Floating Decorations -->
    <div class="floating-decoration text-6xl" style="top: 10%; left: 10%; animation-delay: 0s;">🌻</div>
    <div class="floating-decoration text-6xl" style="top: 20%; right: 15%; animation-delay: 1s;">🎈</div>
    <div class="floating-decoration text-6xl" style="bottom: 20%; left: 20%; animation-delay: 2s;">✨</div>
    <div class="floating-decoration text-6xl" style="bottom: 15%; right: 10%; animation-delay: 1.5s;">🎉</div>
    
    <div class="max-w-4xl mx-auto px-4 py-16 relative z-10">
        <!-- Back Button -->
        <div class="mb-8">
            <a href="{{ route('notes.timeline') }}" class="inline-flex items-center bg-white/90 hover:bg-white text-gray-800 font-semibold px-6 py-3 rounded-full transition-all duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Timeline
            </a>
        </div>

        <!-- Note Content Card -->
        <div class="note-content bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-8 md:p-12 border-4 border-orange-200">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="text-6xl mb-4">🐘💝</div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">{{ $note->title }}</h1>
                <div class="flex items-center justify-center space-x-2 text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-lg font-medium">{{ $note->note_date->format('l, F d, Y') }}</span>
                </div>
            </div>

            <!-- Image -->
            @if($note->image_path)
            <div class="mb-8 rounded-2xl overflow-hidden shadow-lg">
                <img src="{{ asset($note->image_path) }}" alt="{{ $note->title }}" class="w-full max-h-96 object-cover">
            </div>
            @endif

            <!-- Content -->
            <div class="prose prose-lg max-w-none">
                <div class="text-gray-800 leading-relaxed whitespace-pre-line text-lg">
                    {{ $note->content }}
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-12 pt-8 border-t-2 border-orange-200 text-center">
                <div class="flex justify-center space-x-3 text-4xl mb-4">
                    <span class="animate-pulse">🎂</span>
                    <span class="animate-pulse" style="animation-delay: 0.2s">🐘</span>
                    <span class="animate-pulse" style="animation-delay: 0.4s">💕</span>
                    <span class="animate-pulse" style="animation-delay: 0.6s">🌻</span>
                </div>
                <p class="text-gray-600 italic">A special memory just for you...</p>
            </div>
        </div>
    </div>
</div>
@endsection
