@extends('layouts.app')

@section('content')
<!-- Back Navigation -->
<div class="mb-6 flex items-center justify-between">
  <a href="/" class="inline-flex items-center text-green-600 hover:text-green-700 font-medium transition-colors duration-200">
    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
    </svg>
    Kembali ke Daftar Pohon
  </a>
  
  @if($tree->slug === 'bunga-matahari')
  <a href="{{ route('notes.password') }}" class="inline-flex items-center bg-gradient-to-r from-orange-400 to-gray-400 hover:from-orange-500 hover:to-gray-500 text-white px-4 py-2 rounded-full font-medium transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
    <span class="text-2xl mr-2">🐘</span>
    <span>Special Gift for N</span>
  </a>
  @endif
</div>

<!-- Loading State -->
<div id="loadingState" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
  <div class="animate-pulse">
    <!-- Header Skeleton -->
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-6 mb-6">
      <div class="flex items-center justify-between mb-4">
        <div class="h-8 bg-gray-200 rounded w-1/3"></div>
        <div class="h-6 b g-gray-200 rounded w-24"></div>
      </div>
      <div class="h-6 bg-gray-200 rounded w-1/2 mb-2"></div>
      <div class="h-4 bg-gray-200 rounded w-full"></div>
    </div>
    
    <!-- Content Skeleton -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="space-y-6">
        <div>
          <div class="h-5 bg-gray-200 rounded w-32 mb-3"></div>
          <div class="h-4 bg-gray-200 rounded w-full mb-2"></div>
          <div class="h-4 bg-gray-200 rounded w-3/4"></div>
        </div>
        <div>
          <div class="h-5 bg-gray-200 rounded w-24 mb-3"></div>
          <div class="h-4 bg-gray-200 rounded w-full mb-2"></div>
          <div class="h-4 bg-gray-200 rounded w-2/3"></div>
        </div>
      </div>
      <div class="space-y-6">
        <div>
          <div class="h-5 bg-gray-200 rounded w-28 mb-3"></div>
          <div class="h-4 bg-gray-200 rounded w-full mb-2"></div>
          <div class="h-4 bg-gray-200 rounded w-4/5"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tree Container (Hidden initially) -->
<div id="treeContainer" data-id="{{ $tree->id }}" data-slug="{{ $tree->slug }}" class="hidden">
  <!-- Content will be populated by JavaScript -->
</div>

<!-- Error State -->
<div id="errorState" class="hidden text-center py-12">
  <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
    <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
  </div>
  <h2 class="text-2xl font-bold text-gray-900 mb-4">Pohon Tidak Ditemukan</h2>
  <p class="text-gray-600 mb-6">Maaf, data pohon yang Anda cari tidak dapat ditemukan atau telah dihapus.</p>
  <a href="/" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
    </svg>
    Kembali ke Daftar Pohon
  </a>
</div>

@vite(['resources/js/pages/tree.js'])
@endsection
