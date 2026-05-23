@extends('layouts.app')

@section('title', 'Elephant Gate')

@push('styles')
<style>
    .elephant-gate-bg {
        background-image: url('/images/elephant-gate-bg.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    
    .elephant-gate-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(251, 146, 60, 0.9) 0%, rgba(156, 163, 175, 0.9) 100%);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen elephant-gate-bg relative flex items-center justify-center py-12 px-4">
    <div class="relative z-10 max-w-md w-full">
        <!-- Elephant Icon -->
        <div class="text-center mb-8 animate-bounce">
            <span class="text-9xl">🐘</span>
        </div>

        <!-- Question Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-8 border-4 border-orange-300">
            <h1 class="text-3xl font-bold text-center mb-2 bg-gradient-to-r from-orange-500 to-gray-600 bg-clip-text text-transparent">
                Haloooo, Selamat Datang Napritpritprit! 🐘
            </h1>
            <p class="text-center text-gray-600 mb-8">
                Jawab ini yaa! 🌻
            </p>

            @if(session('error'))
            <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                <p class="font-medium">{{ session('error') }}</p>
            </div>
            @endif

            <form action="{{ route('notes.verify') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-3 text-lg">
                        Kira kiraa apa spirit animal (hewan semangat, anjay) yang ga bakal kamu boooosen liat? 🤔
                    </label>
                    <p class="text-sm text-gray-500 mb-4 italic">
                        (Hint: cuman kamu yang tau karena aku biasanya manggil kamu ituu 🐾)
                    </p>
                    <input 
                        type="text" 
                        name="answer" 
                        class="w-full px-4 py-3 border-2 border-orange-200 rounded-xl focus:outline-none focus:border-orange-400 transition-colors text-lg"
                        placeholder="Tulis di sini yaa..."
                        required
                        autocomplete="off"
                    >
                </div>

                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-orange-400 to-gray-500 hover:from-orange-500 hover:to-gray-600 text-white font-bold py-4 px-6 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center space-x-2"
                >
                    <span>🔓</span>
                    <span>Masuk sinii...</span>
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="/tree/bunga-matahari" class="text-gray-500 hover:text-gray-700 text-sm inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali ke Bunga Matahari...
                </a>
            </div>
        </div>

        <!-- Decorative Elements -->
        <div class="mt-8 text-center text-white text-opacity-80 space-y-2">
            <p class="text-sm">🌻 🎂 🎈 🎉 🎁</p>
        </div>
    </div>
</div>
@endsection
