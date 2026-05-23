@extends('layouts.app')

@section('title', 'Happy Birthday! 🎂')

@push('styles')
<style>
    .cake-bg {
        background: linear-gradient(135deg, #fb923c 0%, #f97316 25%, #ea580c 50%, #9ca3af 75%, #6b7280 100%);
        position: relative;
        overflow: hidden;
    }
    
    .cake-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 20% 50%, rgba(251, 146, 60, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(156, 163, 175, 0.3) 0%, transparent 50%);
        animation: pulse 3s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    .confetti-piece {
        position: absolute;
        width: 8px;
        height: 8px;
        animation: confetti-fall 4s linear infinite;
    }
    
    @keyframes confetti-fall {
        to { transform: translateY(100vh) rotate(360deg); opacity: 0; }
    }
    
    .cake-container {
        position: relative;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .cake-container:hover {
        transform: scale(1.05);
    }
    
    .cake {
        max-width: 400px;
        height: auto;
        filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.3));
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .candle-flame {
        font-size: 80px;
        position: absolute;
        top: -60px;
        left: 50%;
        transform: translateX(-50%);
        animation: flicker 1.5s ease-in-out infinite;
        filter: drop-shadow(0 0 20px rgba(251, 146, 60, 0.8));
    }
    
    @keyframes flicker {
        0%, 100% { 
            transform: translateX(-50%) scale(1); 
            opacity: 1;
        }
        25% { 
            transform: translateX(-50%) scale(1.1) translateY(-5px); 
            opacity: 0.9;
        }
        50% { 
            transform: translateX(-50%) scale(0.95) translateY(2px); 
            opacity: 1;
        }
        75% { 
            transform: translateX(-50%) scale(1.05) translateY(-3px); 
            opacity: 0.95;
        }
    }
    
    .blown-out {
        animation: blow-out 0.6s ease-out forwards;
    }
    
    @keyframes blow-out {
        0% { 
            transform: translateX(-50%) scale(1);
            opacity: 1;
        }
        50% { 
            transform: translateX(-50%) scale(1.5) translateY(-30px);
            opacity: 0.5;
        }
        100% { 
            transform: translateX(-50%) scale(2) translateY(-60px);
            opacity: 0;
        }
    }
    
    .celebration-confetti {
        position: fixed;
        pointer-events: none;
        z-index: 9999;
    }
    
    .sparkle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: white;
        border-radius: 50%;
        animation: sparkle 1s ease-out infinite;
    }
    
    @keyframes sparkle {
        0% { 
            opacity: 0;
            transform: scale(0);
        }
        50% { 
            opacity: 1;
            transform: scale(1);
        }
        100% { 
            opacity: 0;
            transform: scale(0);
        }
    }
    
    .message-box {
        animation: fadeIn 0.5s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .glow-text {
        text-shadow: 0 0 20px rgba(251, 146, 60, 0.5),
                     0 0 40px rgba(251, 146, 60, 0.3);
    }
</style>
@endpush

@section('content')
<div class="cake-bg min-h-screen flex items-center justify-center px-4 py-16 relative">
    <!-- Background Confetti -->
    @for($i = 0; $i < 30; $i++)
    <div class="confetti-piece" style="left: {{ rand(0, 100) }}%; top: {{ rand(-20, 0) }}%; animation-delay: {{ rand(0, 4000) }}ms; background: {{ ['#fb923c', '#f97316', '#fbbf24', '#9ca3af', '#f472b6'][ array_rand(['#fb923c', '#f97316', '#fbbf24', '#9ca3af', '#f472b6']) ] }};"></div>
    @endfor
    
    <div class="max-w-2xl mx-auto text-center relative z-10 w-full">
        <!-- Header -->
        <div class="mb-8 message-box">
            <h1 class="text-6xl md:text-7xl font-bold text-white mb-4 drop-shadow-lg glow-text">
                Happy Birthday Napritttt! 🎉
            </h1>
            <p class="text-xl md:text-2xl text-white/90 drop-shadow mb-6">
                Make a wish and blow this candle! 🌟
            </p>
            <div class="flex justify-center space-x-3 text-3xl mb-4">
                <span class="animate-pulse">🎈</span>
                <span class="animate-pulse" style="animation-delay: 0.2s">🎁</span>
                <span class="animate-pulse" style="animation-delay: 0.4s">✨</span>
                <span class="animate-pulse" style="animation-delay: 0.6s">🌻</span>
                <span class="animate-pulse" style="animation-delay: 0.8s">🐘</span>
            </div>
        </div>

        <!-- Cake Container -->
        <div class="relative inline-block">
            <div id="cakeContainer" class="cake-container" onclick="blowCandle()">
                <div id="candle" class="candle-flame">🕯️</div>
                <img src="{{ asset('uploads/cake.png') }}" alt="Birthday Cake" class="cake w-96 h-96 object-contain" style="animation: float 3s ease-in-out infinite;">
                
                <!-- Sparkles around cake -->
                @for($i = 0; $i < 8; $i++)
                <div class="sparkle" style="left: {{ 50 + cos($i * 45 * pi() / 180) * 200 }}px; top: {{ 200 + sin($i * 45 * pi() / 180) * 200 }}px; animation-delay: {{ $i * 0.2 }}s;"></div>
                @endfor
            </div>
        </div>

        <!-- Instruction Text -->
        <div id="instruction" class="mt-8 message-box">
            <p class="text-white text-lg md:text-xl drop-shadow animate-pulse">
                👆 Bayangin aja tiup waktu kamu pencet lilinnya
            </p>
        </div>

        <!-- Hidden Message (appears after blowing) -->
        <div id="revealMessage" class="hidden mt-8">
            <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-8 message-box">
                <div class="text-6xl mb-4">🎊🐘🎊</div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    The best wishes i praise just for you, nap ✨
                </h2>
                <p class="text-gray-700 text-lg mb-6">
                    I have prepared some special notes
                </p>
                <button onclick="goToTimeline()" class="bg-gradient-to-r from-orange-400 to-gray-400 hover:from-orange-500 hover:to-gray-500 text-white font-bold text-lg px-8 py-4 rounded-full transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                    See Your Notes i made for you! 🎂
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let isBlown = false;

function blowCandle() {
    if (isBlown) return;
    isBlown = true;
    
    const candle = document.getElementById('candle');
    const instruction = document.getElementById('instruction');
    const revealMessage = document.getElementById('revealMessage');
    const cakeContainer = document.getElementById('cakeContainer');
    
    // Remove click handler
    cakeContainer.style.cursor = 'default';
    cakeContainer.onclick = null;
    
    // Blow out animation
    candle.classList.add('blown-out');
    
    // Hide instruction
    setTimeout(() => {
        instruction.style.opacity = '0';
        instruction.style.transition = 'opacity 0.5s';
    }, 300);
    
    // Create celebration confetti
    createCelebrationConfetti();
    
    // Show message after animation
    setTimeout(() => {
        instruction.classList.add('hidden');
        revealMessage.classList.remove('hidden');
    }, 1000);
}

function createCelebrationConfetti() {
    const colors = ['#fb923c', '#f97316', '#fbbf24', '#9ca3af', '#f472b6', '#a78bfa', '#34d399'];
    const confettiCount = 100;
    
    for (let i = 0; i < confettiCount; i++) {
        setTimeout(() => {
            const confetti = document.createElement('div');
            confetti.className = 'celebration-confetti';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.top = '-20px';
            confetti.style.width = (Math.random() * 10 + 5) + 'px';
            confetti.style.height = (Math.random() * 10 + 5) + 'px';
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
            confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
            
            document.body.appendChild(confetti);
            
            const animation = confetti.animate([
                { 
                    transform: `translateY(0) rotate(0deg)`,
                    opacity: 1 
                },
                { 
                    transform: `translateY(${window.innerHeight + 100}px) rotate(${Math.random() * 720 - 360}deg)`,
                    opacity: 0 
                }
            ], {
                duration: Math.random() * 2000 + 2000,
                easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
            });
            
            animation.onfinish = () => confetti.remove();
        }, i * 10);
    }
}

function goToTimeline() {
    window.location.href = '{{ route("notes.timeline") }}';
}
</script>
@endsection
