@extends('layouts.app')

@section('title', 'Peta Digital Padukuhan Samparan')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-emerald-600 to-emerald-700 text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <span id="village-name">Peta Digital Padukuhan Samparan</span>
            </h1>
            <p class="text-xl mb-6 text-emerald-100" id="village-address">
                Caturharjo, Pandak, Bantul, DIY
            </p>
            <div class="flex flex-wrap justify-center gap-8 text-center">
                <div class="bg-white/10 rounded-lg p-4 backdrop-blur-sm">
                    <div class="text-2xl font-bold" id="population">450 jiwa</div>
                    <div class="text-sm text-emerald-100">Populasi</div>
                </div>
                <div class="bg-white/10 rounded-lg p-4 backdrop-blur-sm">
                    <div class="text-2xl font-bold" id="households">125 KK</div>
                    <div class="text-sm text-emerald-100">Kepala Keluarga</div>
                </div>
                <div class="bg-white/10 rounded-lg p-4 backdrop-blur-sm">
                    <div class="text-2xl font-bold" id="area">2.5 km²</div>
                    <div class="text-sm text-emerald-100">Luas Area</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-8 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Map Controls -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-map-marked text-emerald-600 mr-2"></i>
                        Tombol RT
                    </h3>
                    <div class="space-y-3" id="rt-controls">
                        <!-- RT layer controls will be populated by JavaScript -->
                    </div>
                    
                    <div class="border-t border-gray-200 my-4"></div>
                    
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-layer-group text-emerald-600 mr-2"></i>
                        Tombol Kontrol Fasilitas
                    </h3>
                    <div class="space-y-3" id="facility-controls">
                        <!-- Facility layer controls will be populated by JavaScript -->
                    </div>
                </div>
            </div>

            <!-- Interactive Map -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">
                            <i class="fas fa-map-marked-alt text-emerald-600 mr-2"></i>
                            Peta Interaktif
                        </h2>
                        <p class="text-sm text-gray-600 mt-1">
                            Jelajahi lokasi dan fasilitas di Padukuhan Samparan
                        </p>
                    </div>
                    <div id="map" class="h-96 lg:h-[600px]"></div>
                </div>
            </div>
        </div>

        <!-- Village Facilities -->
        <div class="mt-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">
                    <i class="fas fa-building text-emerald-600 mr-2"></i>
                    Fasilitas Dusun
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="facilities-grid">
                    <!-- Facilities will be populated by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Village Information -->
        <div class="mt-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">
                    <i class="fas fa-info-circle text-emerald-600 mr-2"></i>
                    Informasi Dusun
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <i class="fas fa-user-tie text-2xl text-emerald-600 mb-3"></i>
                        <h4 class="font-semibold text-gray-900">Kepala Dusun</h4>
                        <p class="text-sm text-gray-600 mt-1">Bapak Suyanto</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <i class="fas fa-phone text-2xl text-emerald-600 mb-3"></i>
                        <h4 class="font-semibold text-gray-900">Telepon</h4>
                        <p class="text-sm text-gray-600 mt-1">+62 274-XXXXXX</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <i class="fas fa-envelope text-2xl text-emerald-600 mb-3"></i>
                        <h4 class="font-semibold text-gray-900">Email</h4>
                        <p class="text-sm text-gray-600 mt-1">samparan.caturharjo@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="mt-8">
            <div class="bg-gradient-to-r from-blue-50 to-emerald-50 rounded-xl border border-blue-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-lightbulb text-blue-600 mr-2"></i>
                    Cara Menggunakan Peta
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-mouse-pointer text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">Klik Marker</h4>
                            <p class="text-sm text-gray-600">Klik pada marker untuk melihat detail lokasi</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-toggle-on text-emerald-600 text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">Toggle Layer</h4>
                            <p class="text-sm text-gray-600">Gunakan kontrol layer untuk menampilkan/menyembunyikan kategori</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-search-plus text-purple-600 text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">Zoom Peta</h4>
                            <p class="text-sm text-gray-600">Gunakan tombol + dan - atau scroll mouse untuk zoom</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-hand-rock text-orange-600 text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">Geser Peta</h4>
                            <p class="text-sm text-gray-600">Drag untuk menggeser peta ke area lain</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@vite('resources/js/pages/maps.js')
@endsection