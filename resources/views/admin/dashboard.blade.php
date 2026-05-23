@extends('layouts.app')

@section('content')
<!-- Dashboard Header -->
<div class="bg-gradient-to-r from-green-100 to-emerald-100 rounded-2xl p-8 mb-8">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
      <p class="text-gray-600">Kelola data pohon dan sistem QR Code</p>
      <div class="mt-2">
        <span class="text-sm text-gray-500">Welcome, </span>
        <span class="text-sm font-medium text-gray-700" id="adminName">Admin</span>
      </div>
    </div>
    <div class="flex items-center space-x-4">
      <div class="bg-white rounded-lg px-4 py-2 shadow-sm">
        <div class="text-sm text-gray-500">Total Pohon</div>
        <div class="text-2xl font-bold text-green-600" id="totalTreesCount">-</div>
      </div>
      <button 
        id="logoutButton"
        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        Logout
      </button>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
  <!-- QR Code Actions -->
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center mb-4">
      <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM12 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 ml-3">QR Code Manager</h3>
    </div>
    <div class="space-y-3">
      <button 
        id="btnGenerateQR" 
        class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Generate QR untuk Semua
      </button>
      <button 
        id="btnDownloadQR" 
        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Download ZIP QR
      </button>
    </div>
  </div>

  <!-- Data Management -->
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center mb-4">
      <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
          <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 ml-3">Data Manager</h3>
    </div>
    <div class="space-y-3">
      <button 
        id="btnFindDuplicates" 
        class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        Cari Duplikasi
      </button>
      <button 
        id="btnViewLogs" 
        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Lihat Log Import
      </button>
    </div>
  </div>

  <!-- System Status -->
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center mb-4">
      <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 ml-3">System Status</h3>
    </div>
    <div class="space-y-2">
      <div class="flex items-center justify-between">
        <span class="text-sm text-gray-600">API Status</span>
        <span class="flex items-center text-green-600">
          <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          Online
        </span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-sm text-gray-600">Database</span>
        <span class="flex items-center text-green-600">
          <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          Connected
        </span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-sm text-gray-600">Last Import</span>
        <span class="text-sm text-gray-500" id="lastImportTime">-</span>
      </div>
    </div>
  </div>
  
  <!-- Notes Management (Hidden Elephant Feature) -->
  <div class="bg-gradient-to-br from-orange-50 to-gray-50 rounded-xl shadow-sm border-2 border-orange-200 p-6">
    <div class="flex items-center mb-4">
      <div class="w-12 h-12 bg-gradient-to-r from-orange-400 to-gray-400 rounded-lg flex items-center justify-center">
        <span class="text-2xl">🐘</span>
      </div>
      <h3 class="text-lg font-semibold text-gray-900 ml-3">Little Memories</h3>
    </div>
    <div class="space-y-3">
      <button 
        id="btnManageNotes" 
        class="w-full bg-gradient-to-r from-orange-400 to-gray-400 hover:from-orange-500 hover:to-gray-500 text-white px-4 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
        Manage Notes
      </button>
      <a 
        href="{{ route('notes.timeline') }}" 
        target="_blank"
        class="w-full bg-white hover:bg-gray-50 text-gray-700 border-2 border-orange-200 px-4 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
        </svg>
        View Timeline
      </a>
    </div>
  </div>
</div>

<!-- Import Data Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-8">
  <div class="flex items-center mb-6">
    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
      <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
      </svg>
    </div>
    <div class="ml-4">
      <h2 class="text-xl font-semibold text-gray-900">Import Data Pohon</h2>
      <p class="text-gray-600">Upload file JSON atau Excel untuk menambah data pohon</p>
    </div>
  </div>

  <form id="importForm" class="space-y-6">
    <!-- File Upload Area -->
    <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-green-400 transition-colors duration-200">
      <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <div class="space-y-2">
        <input 
          type="file" 
          id="importFile" 
          accept=".json,.xlsx,.xls" 
          class="hidden" 
        />
        <label for="importFile" class="cursor-pointer">
          <span class="mt-2 block text-sm font-medium text-gray-900">
            Klik untuk upload file atau drag & drop
          </span>
          <span class="mt-1 block text-sm text-gray-500">
            JSON, XLSX, atau XLS hingga 10MB
          </span>
        </label>
      </div>
    </div>

    <!-- Selected File Info -->
    <div id="fileInfo" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4">
      <div class="flex items-center">
        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
        </svg>
        <span class="ml-2 text-sm text-blue-800" id="fileName"></span>
        <button type="button" onclick="clearFile()" class="ml-auto text-blue-600 hover:text-blue-800">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Import Button -->
    <button 
      type="submit"
      id="importButton"
      class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
    >
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
      </svg>
      <span id="importButtonText">Import Data</span>
    </button>
  </form>

  <!-- Import Result -->
  <div id="importResult" class="mt-6 hidden"></div>
</div>

  <!-- Trees Management Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
  <div class="flex items-center justify-between mb-6">
    <div class="flex items-center">
      <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
          <path d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
      </div>
      <div class="ml-4">
        <h2 class="text-xl font-semibold text-gray-900">Manajemen Pohon</h2>
        <p class="text-gray-600">Kelola dan edit data pohon yang tersimpan</p>
      </div>
    </div>
    
    <!-- Search & Filter -->
    <div class="flex items-center space-x-3">
      <button 
        id="addTreeButton"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Pohon
      </button>
      <input 
        type="text" 
        id="searchTrees" 
        placeholder="Cari pohon..." 
        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
      />
      <button 
        id="refreshTrees"
        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
      </button>
    </div>
  </div>

  <!-- Selection Controls -->
  <div class="flex items-center justify-between mb-4">
    <div class="flex items-center space-x-4">
      <button 
        onclick="selectAllTrees()"
        class="text-sm text-blue-600 hover:text-blue-800 font-medium"
      >
        Pilih Semua
      </button>
      <button 
        onclick="deselectAllTrees()"
        class="text-sm text-gray-600 hover:text-gray-800 font-medium"
      >
        Hapus Pilihan
      </button>
      <span id="selectedInfo" class="text-sm text-green-600 font-medium hidden"></span>
    </div>
    
    <div class="text-sm text-gray-500">
      Total: <span id="totalDisplayed">0</span> pohon
    </div>
  </div>

  <!-- Trees Grid -->
  <div id="adminTrees" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <!-- Content will be populated by JavaScript -->
  </div>

  <!-- Loading State -->
  <div id="treesLoading" class="text-center py-12 hidden">
    <div class="inline-flex items-center">
      <svg class="animate-spin -ml-1 mr-3 h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span class="text-gray-600">Memuat data pohon...</span>
    </div>
  </div>
</div>

<!-- Tree Detail Modal -->
<div id="treeDetailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
  <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-bold text-gray-900">Detail Pohon</h3>
      <button onclick="closeTreeDetailModal()" class="text-gray-400 hover:text-gray-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    
    <div id="treeDetailContent" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Tree details will be populated here -->
    </div>
  </div>
</div>

<!-- Edit Tree Modal -->
<div id="editTreeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
  <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-bold text-gray-900">Edit Pohon</h3>
      <button onclick="closeEditTreeModal()" class="text-gray-400 hover:text-gray-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    
    <form id="editTreeForm" class="space-y-4">
      <input type="hidden" id="editTreeId" />
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label for="editName" class="block text-sm font-medium text-gray-700 mb-1">Nama Pohon</label>
          <input 
            type="text" 
            id="editName" 
            name="name" 
            required 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editScientificName" class="block text-sm font-medium text-gray-700 mb-1">Nama Ilmiah</label>
          <input 
            type="text" 
            id="editScientificName" 
            name="scientific_name" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editFamily" class="block text-sm font-medium text-gray-700 mb-1">Famili</label>
          <input 
            type="text" 
            id="editFamily" 
            name="family" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editGenus" class="block text-sm font-medium text-gray-700 mb-1">Genus</label>
          <input 
            type="text" 
            id="editGenus" 
            name="genus" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editSpecies" class="block text-sm font-medium text-gray-700 mb-1">Spesies</label>
          <input 
            type="text" 
            id="editSpecies" 
            name="species" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editDiameter" class="block text-sm font-medium text-gray-700 mb-1">Diameter (cm)</label>
          <input 
            type="number" 
            id="editDiameter" 
            name="diameter" 
            step="0.01"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editHeight" class="block text-sm font-medium text-gray-700 mb-1">Tinggi (m)</label>
          <input 
            type="number" 
            id="editHeight" 
            name="height" 
            step="0.01"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editAge" class="block text-sm font-medium text-gray-700 mb-1">Umur (tahun)</label>
          <input 
            type="number" 
            id="editAge" 
            name="age" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editLatitude" class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
          <input 
            type="number" 
            id="editLatitude" 
            name="latitude" 
            step="any"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editLongitude" class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
          <input 
            type="number" 
            id="editLongitude" 
            name="longitude" 
            step="any"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editLocation" class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
          <input 
            type="text" 
            id="editLocation" 
            name="location" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
        
        <div>
          <label for="editCarbonAbsorption" class="block text-sm font-medium text-gray-700 mb-1">Serapan Karbon (kg/tahun)</label>
          <input 
            type="number" 
            id="editCarbonAbsorption" 
            name="carbon_absorption" 
            step="0.01"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
          />
        </div>
      </div>
      
      <div>
        <label for="editDescription" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea 
          id="editDescription" 
          name="description" 
          rows="3"
          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
        ></textarea>
      </div>
      
      <div>
        <label for="editBenefits" class="block text-sm font-medium text-gray-700 mb-1">Manfaat</label>
        <textarea 
          id="editBenefits" 
          name="benefits" 
          rows="3"
          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-green-500"
        ></textarea>
      </div>
      
      <div class="flex justify-end space-x-3 pt-4">
        <button 
          type="button" 
          onclick="closeEditTreeModal()" 
          class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors"
        >
          Batal
        </button>
        <button 
          type="submit" 
          class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors"
        >
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Notes Management Modal -->
<div id="notesModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
  <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full mx-4 max-h-[90vh] overflow-hidden">
    <div class="bg-gradient-to-r from-orange-500 to-gray-500 px-6 py-4 flex items-center justify-between">
      <div class="flex items-center">
        <span class="text-3xl mr-3">🐘</span>
        <h2 class="text-2xl font-bold text-white">Little Memories Management</h2>
      </div>
      <button onclick="closeNotesModal()" class="text-white hover:text-gray-200">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    
    <div class="p-6 overflow-y-auto max-h-[calc(90vh-80px)]">
      <!-- Add/Edit Note Form -->
      <div class="mb-8 bg-gradient-to-br from-orange-50 to-gray-50 rounded-xl p-6 border-2 border-orange-200">
        <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
          <span class="mr-2">✍️</span>
          <span id="noteFormTitle">Add New Memory</span>
        </h3>
        <form id="noteForm" class="space-y-4">
          <input type="hidden" id="noteId" name="noteId">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Memory Title *</label>
              <input 
                type="text" 
                id="noteTitle" 
                name="title" 
                required
                class="w-full px-3 py-2 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400"
                placeholder="e.g., Our First Adventure"
              />
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
              <input 
                type="date" 
                id="noteDate" 
                name="note_date" 
                required
                class="w-full px-3 py-2 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400"
              />
            </div>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Memory Content *</label>
            <textarea 
              id="noteContent" 
              name="content" 
              rows="5"
              required
              class="w-full px-3 py-2 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400"
              placeholder="Write your memory here... ✨"
            ></textarea>
            <p class="text-xs text-gray-500 mt-1">You can use line breaks for formatting</p>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Memory Image (optional)</label>
            <input 
              type="file" 
              id="noteImage" 
              name="image" 
              accept="image/webp"
              class="w-full px-3 py-2 border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400"
            />
            <p class="text-xs text-gray-500 mt-1">Upload a WebP photo to make this memory extra special 📸 (lightweight format)</p>
            <div id="imagePreview" class="mt-2 hidden">
              <img id="previewImg" src="" alt="Preview" class="h-32 rounded-lg object-cover">
            </div>
          </div>
          
          <div class="bg-orange-50 border-2 border-orange-200 rounded-lg p-4">
            <div class="flex items-center mb-2">
              <input 
                type="checkbox" 
                id="lockNote" 
                onchange="togglePasswordField()"
                class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded"
              />
              <label for="lockNote" class="ml-2 block text-sm font-medium text-gray-700">
                🔒 Lock this memory with a password
              </label>
            </div>
            <div id="passwordField" class="hidden mt-3">
              <label class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
              <input 
                type="text" 
                id="notePassword" 
                name="password" 
                placeholder="Enter password to unlock this memory..."
                class="w-full px-3 py-2 border border-orange-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400"
              />
              <p class="text-xs text-gray-600 mt-1">💡 Tip: Use the page number from her book!</p>
            </div>
          </div>
          
          <div class="flex justify-end space-x-3">
            <button 
              type="button"
              onclick="resetNoteForm()" 
              class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium"
            >
              Reset
            </button>
            <button 
              type="submit" 
              class="px-6 py-2 bg-gradient-to-r from-orange-400 to-gray-400 hover:from-orange-500 hover:to-gray-500 text-white rounded-lg transition-colors font-medium flex items-center"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              Save Memory
            </button>
          </div>
        </form>
      </div>
      
      <!-- Notes List -->
      <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
          <span class="mr-2">📚</span>
          All Memories
        </h3>
        <div id="notesList" class="space-y-4">
          <!-- Notes will be loaded here -->
          <div class="text-center py-8 text-gray-500">
            Loading memories... 🐘
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- QR Code Script -->
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>

@vite(['resources/js/pages/admin-dashboard.js'])
@endsection
