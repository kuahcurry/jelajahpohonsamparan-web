@extends('layouts.app')

@section('title', 'Little Memories Timeline')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<style>
    .birthday-bg {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 25%, #ea580c 50%, #9ca3af 75%, #6b7280 100%);
        position: relative;
        overflow: hidden;
        min-height: 150vh;
    }
    
    .birthday-bg::before {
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
    
    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #f59e0b;
        animation: confetti-fall 3s linear infinite;
    }
    
    @keyframes confetti-fall {
        to { transform: translateY(100vh) rotate(360deg); }
    }
    
    .timeline-line {
        position: relative;
        height: 8px;
        background: white;
        margin: 150px 0 450px 0;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.5);
    }
    
    .timeline-item {
        position: absolute;
        width: 350px;
    }
    
    .timeline-dot {
        position: absolute;
        width: 80px;
        height: 80px;
        background: white;
        border: 6px solid #fb923c;
        border-radius: 50%;
        z-index: 10;
        top: 50%;
        transform: translate(-50%, -50%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
        color: #f97316;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    
    .timeline-dot:hover {
        transform: translate(-50%, -50%) scale(1.1);
        box-shadow: 0 6px 20px rgba(251, 146, 60, 0.4);
    }
    
    .timeline-connector {
        position: absolute;
        width: 3px;
        height: 80px;
        background: linear-gradient(to bottom, #fb923c, transparent);
        left: 50%;
        transform: translateX(-50%);
    }
    
    .note-card {
        transition: all 0.3s ease;
    }
    
    .note-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .timeline-scroll-container {
        overflow-x: auto;
        overflow-y: hidden;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(251, 146, 60, 0.5) rgba(255, 255, 255, 0.1);
    }
    
    .timeline-scroll-container::-webkit-scrollbar {
        height: 12px;
    }
    
    .timeline-scroll-container::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
    
    .timeline-scroll-container::-webkit-scrollbar-thumb {
        background: rgba(251, 146, 60, 0.5);
        border-radius: 10px;
        border: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .timeline-scroll-container::-webkit-scrollbar-thumb:hover {
        background: rgba(251, 146, 60, 0.8);
    }
    
    .scroll-hint {
        animation: scroll-hint 2s ease-in-out infinite;
    }
    
    @keyframes scroll-hint {
        0%, 100% { transform: translateX(0); opacity: 1; }
        50% { transform: translateX(10px); opacity: 0.5; }
    }
</style>
@endpush

@section('content')
<div class="birthday-bg min-h-screen py-12 px-4 relative">
    <!-- Decorative Confetti -->
    @for($i = 0; $i < 20; $i++)
    <div class="confetti" style="left: {{ rand(0, 100) }}%; animation-delay: {{ rand(0, 3000) }}ms; background: {{ ['#fb923c', '#f97316', '#9ca3af', '#fbbf24'][ array_rand(['#fb923c', '#f97316', '#9ca3af', '#fbbf24']) ] }};"></div>
    @endfor
    
    <div class="max-w-5xl mx-auto relative z-10">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="text-8xl mb-4 animate-bounce">🐘🎂</div>
            <h1 class="text-5xl font-bold text-white mb-4 drop-shadow-lg">
                Little Elephant's Notes Timeline
            </h1>
            <p class="text-xl text-white/90 drop-shadow">
                A collection of beautiful notes for you only! 🎂
            </p>
            <div class="mt-6 flex justify-center space-x-4 text-4xl">
                <span class="animate-pulse">🌻</span>
                <span class="animate-pulse" style="animation-delay: 0.2s">🎈</span>
                <span class="animate-pulse" style="animation-delay: 0.4s">🎉</span>
                <span class="animate-pulse" style="animation-delay: 0.6s">🎁</span>
                <span class="animate-pulse" style="animation-delay: 0.8s">✨</span>
            </div>
        </div>

        @if($notes->isEmpty())
        <!-- Empty State -->
        <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-12 text-center">
            <span class="text-6xl mb-4 block">📝</span>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Blum ada isinya nih</h2>
            <p class="text-gray-600">Notes nya harusnya ada disini deh, mana ya? 🐘</p>
        </div>
        @else
        <!-- Scroll Hint -->
        <div class="text-center mb-4">
            <p class="text-xl text-white/90 drop-shadow">
                <span>Scroll untuk lihat semua notes</span>
            </p>
        </div>
        
        <!-- Responsive Horizontal Timeline Container -->
        <div class="timeline-scroll-container relative px-4 md:px-8 lg:px-16 pb-8" style="margin-top: 50px;">
            <div style="min-width: max-content;">
                <!-- Timeline Line -->
                <div class="timeline-line relative" style="margin: 150px auto 500px auto; width: {{ count($notes) * 400 }}px; min-width: 800px;">
                    @foreach($notes as $index => $note)
                    @php
                        $totalNotes = count($notes);
                        $position = $totalNotes > 1 ? ($index / ($totalNotes - 1)) * 100 : 50;
                        $isAlternate = $index % 2 == 1;
                    @endphp
                    
                    <!-- Timeline Item -->
                    <div class="timeline-item" style="left: {{ $position }}%; bottom: -250px;">
                        
                        <!-- Date Circle -->
                        <div class="timeline-dot {{ $note->isLocked() ? 'border-gray-400' : 'border-orange-400' }}" 
                             style="left: 50%; top: -60px;">
                            @if($note->isLocked())
                                🔒
                            @else
                                {{ $note->note_date->format('d') }}
                                <br>
                                <small style="font-size: 10px;">{{ $note->note_date->format('M') }}</small>
                            @endif
                        </div>
                        
                        <!-- Note Title Card -->
                        <a href="{{ route('note.show', $note->id) }}" class="block no-underline">
                            <div class="note-card bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl p-5 border-4 {{ $note->isLocked() ? 'border-gray-300' : 'border-orange-300' }} cursor-pointer hover:border-orange-400 hover:shadow-2xl transition-all duration-300 hover:transform hover:scale-105 min-h-[100px] flex items-center justify-center">
                                <div class="text-center w-full px-2">
                                    @if($note->isLocked())
                                        <div class="text-2xl mb-2">🔒</div>
                                    @endif
                                    <h3 class="text-sm font-bold text-gray-800 leading-tight mb-2">{{ $note->title }}</h3>
                                    @if(!$note->isLocked())
                                        <p class="text-xs text-orange-600 font-medium">📅 {{ $note->note_date->format('d M Y') }}</p>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
        <!-- Footer Navigation -->
        <div class="mt-12 text-center">
            <a href="/tree/bunga-matahari" class="inline-flex items-center bg-white/90 hover:bg-white text-gray-800 font-semibold px-6 py-3 rounded-full transition-all duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Pohon Bunga Matahari...
            </a>
        </div>
    </div>
</div>
@endsection
