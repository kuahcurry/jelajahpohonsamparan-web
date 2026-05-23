@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-md w-full text-center">
    <!-- Error Icon -->
    <div class="mx-auto h-24 w-24 bg-red-100 rounded-full flex items-center justify-center mb-6">
      <svg class="h-12 w-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.314 15.5c-.77.833.192 2.5 1.732 2.5z"></path>
      </svg>
    </div>

    <!-- Error Message -->
    <h1 class="text-3xl font-bold text-gray-900 mb-4">Pohon Tidak Ditemukan</h1>
    <p class="text-gray-600 mb-6">
      Maaf, pohon dengan kode "{{ $slug }}" tidak ditemukan dalam database kami.
    </p>

    <!-- Action Buttons -->
    <div class="space-y-3">
      <a href="/" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 inline-block">
        Kembali ke Daftar Pohon
      </a>
      
      <a href="/maps" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 inline-block">
        Lihat Peta Pohon
      </a>
      
      <p class="text-sm text-gray-500 mt-4">
        Jika Anda mengakses halaman ini melalui QR Code, kemungkinan QR Code tersebut sudah tidak valid atau pohon telah dipindahkan.
      </p>
    </div>
  </div>
</div>
@endsection
