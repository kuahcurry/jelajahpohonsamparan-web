<!doctype html>
<html lang="en" class="h-full bg-gradient-to-br from-green-50 to-emerald-50">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pohon Pintar - Smart Tree QR System</title>
  @vite(['resources/css/app.css'])
  @stack('styles')
</head>
<body class="min-h-full text-gray-900 antialiased">
  <!-- Enhanced Header with gradient and shadow -->
  <header class="bg-gradient-to-r from-green-600 to-emerald-600 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <!-- Logo/Brand -->
        <div class="flex items-center">
          <a href="/" class="flex items-center space-x-2">
            <div class="h-8 w-8 bg-white rounded-lg flex items-center justify-center">
              <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <div>
              <h1 class="text-xl font-bold text-white">Pohon Pintar</h1>
              <p class="text-xs text-green-100 hidden sm:block">Smart Tree QR System</p>
            </div>
          </a>
        </div>

        <!-- Navigation -->
        <nav class="hidden md:flex space-x-8">
          <a href="/" class="text-green-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 hover:bg-green-700">
            <svg class="inline-block w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Home
          </a>
          <a href="/admin" class="text-green-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 hover:bg-green-700">
            <svg class="inline-block w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/>
            </svg>
            Admin
          </a>
          <a href="/maps" class="text-green-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 hover:bg-green-700">
            <svg class="inline-block w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
            </svg>
            Maps
          </a>
        </nav>

        <!-- Mobile menu button -->
        <div class="md:hidden">
          <button type="button" class="bg-green-700 inline-flex items-center justify-center p-2 rounded-md text-green-100 hover:text-white hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
            <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content with improved spacing -->
  <main class="flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      {{ $slot ?? '' }}
      @yield('content')
    </div>
  </main>

  <!-- Enhanced Footer -->
  <footer class="bg-gray-800 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Logo and Description -->
        <div class="col-span-1">
          <div class="flex items-center space-x-2 mb-4">
            <div class="h-8 w-8 bg-green-600 rounded-lg flex items-center justify-center">
              <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <span class="text-xl font-bold text-white">Pohon Pintar</span>
          </div>
          <p class="text-gray-400 mb-4">Sistem QR Code pintar untuk identifikasi dan informasi pohon. Jelajahi keanekaragaman flora dengan teknologi modern.</p>
        </div>

        <!-- Quick Links -->
        <div class="col-span-1">
          <h3 class="text-white font-semibold mb-4">Quick Links</h3>
          <ul class="space-y-2">
            <li><a href="/" class="text-gray-400 hover:text-green-400 transition-colors">Home</a></li>
            <li><a href="/admin" class="text-gray-400 hover:text-green-400 transition-colors">Admin Panel</a></li>
            <li><a href="/maps" class="text-gray-400 hover:text-green-400 transition-colors">Tree Maps</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-span-1">
          <h3 class="text-white font-semibold mb-4">Contact</h3>
          <p class="text-gray-400 mb-2">KKN Proker Keilmuan</p>
          <p class="text-gray-400 mb-2">Website Pohon Pintar</p>
          <p class="text-gray-400">© {{ date('Y') }} All rights reserved.</p>
        </div>
      </div>
      
      <div class="border-t border-gray-700 mt-8 pt-8 text-center">
        <p class="text-gray-400 text-sm">Built with ❤️ using Laravel & Tailwind CSS</p>
      </div>
    </div>
  </footer>

  @vite(['resources/js/app.js'])
</body>
</html>
