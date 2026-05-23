@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-green-100 to-emerald-100 rounded-2xl p-8 mb-8">
  <div class="max-w-3xl">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">
      Jelajahi Dunia <span class="text-green-600">Pohon</span>
    </h1>
    <p class="text-xl text-gray-600 mb-6">
      Temukan informasi lengkap tentang berbagai jenis pohon dengan teknologi QR Code yang mudah dan praktis.
    </p>
    
    <!-- Enhanced Search Bar -->
    <div class="bg-white rounded-xl shadow-lg p-2 flex items-center gap-3 max-w-2xl">
      <div class="flex-1 flex items-center">
        <svg class="w-5 h-5 text-gray-400 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <input 
          id="searchInput" 
          class="w-full px-4 py-3 text-gray-700 bg-transparent border-0 focus:outline-none focus:ring-0 placeholder-gray-400" 
          placeholder="Cari nama lokal atau nama ilmiah pohon..." 
        />
      </div>
      <button 
        id="searchBtn" 
        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center gap-2"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        Cari
      </button>
    </div>
  </div>
</div>

<!-- Stats Section -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
      <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
      </svg>
    </div>
    <h3 class="text-2xl font-bold text-gray-900" id="totalTrees">-</h3>
    <p class="text-gray-600">Total Pohon</p>
  </div>
  
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
      <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM12 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1V4zM12 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-3z" clip-rule="evenodd"/>
      </svg>
    </div>
    <h3 class="text-2xl font-bold text-gray-900">QR Code</h3>
    <p class="text-gray-600">Teknologi</p>
  </div>
  
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
    <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
      <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
      </svg>
    </div>
    <h3 class="text-2xl font-bold text-gray-900">Mudah</h3>
    <p class="text-gray-600">Digunakan</p>
  </div>
</div>

<!-- Trees Grid Section -->
<div class="mb-8">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Daftar Pohon</h2>
    <div id="resultsInfo" class="text-gray-600"></div>
  </div>
  
  <!-- Loading State -->
  <div id="loadingState" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <!-- Skeleton cards -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 animate-pulse">
      <div class="h-4 bg-gray-200 rounded w-3/4 mb-3"></div>
      <div class="h-3 bg-gray-200 rounded w-1/2 mb-2"></div>
      <div class="h-3 bg-gray-200 rounded w-full mb-1"></div>
      <div class="h-3 bg-gray-200 rounded w-2/3"></div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 animate-pulse">
      <div class="h-4 bg-gray-200 rounded w-3/4 mb-3"></div>
      <div class="h-3 bg-gray-200 rounded w-1/2 mb-2"></div>
      <div class="h-3 bg-gray-200 rounded w-full mb-1"></div>
      <div class="h-3 bg-gray-200 rounded w-2/3"></div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 animate-pulse">
      <div class="h-4 bg-gray-200 rounded w-3/4 mb-3"></div>
      <div class="h-3 bg-gray-200 rounded w-1/2 mb-2"></div>
      <div class="h-3 bg-gray-200 rounded w-full mb-1"></div>
      <div class="h-3 bg-gray-200 rounded w-2/3"></div>
    </div>
  </div>
  
  <!-- Trees Grid -->
  <div id="treesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 hidden"></div>
  
  <!-- Empty State -->
  <div id="emptyState" class="text-center py-12 hidden">
    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
      <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
      </svg>
    </div>
    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada pohon ditemukan</h3>
    <p class="text-gray-500 mb-4">Coba ubah kata kunci pencarian Anda</p>
    <button onclick="document.getElementById('searchInput').value=''; document.getElementById('searchBtn').click();" class="text-green-600 hover:text-green-700 font-medium">
      Tampilkan semua pohon
    </button>
  </div>
</div>

<!-- Enhanced Pagination -->
<div id="pagination" class="flex justify-center items-center gap-3"></div>

@vite(['resources/js/pages/home.js'])
@endsection
