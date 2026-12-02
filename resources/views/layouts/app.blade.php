<!doctype html>
<html>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
  <title>SATUDATA - Data Terpadu Kabupaten Karimun</title>
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
</head>

<body class="bg-white text-slate-900 overflow-x-hidden">

  <header x-data="{ open: false }" @click.outside="open = false"
    class="border-b border-gray-100 bg-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 ">
      <div class="flex justify-between items-center h-16">

        <div class="flex-shrink-0 flex items-center">
          <a href="/">
            <span
              class="text-orange-600 hover:text-orange-700 duration-300 font-extrabold text-2xl tracking-tighter">SATUDATA</span>
          </a>
        </div>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex space-x-8 h-full">
          <a href="/"
            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm
        {{ request()->is('/')
            ? 'border-red-600 font-semibold text-gray-900'
            : 'border-transparent font-medium text-gray-500 hover:text-gray-900 hover:border-gray-300' }}">
            Beranda
          </a>

          <a href="/dataset"
            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm
        {{ request()->is('dataset*')
            ? 'border-red-600 font-semibold text-gray-900'
            : 'border-transparent font-medium text-gray-500 hover:text-gray-900 hover:border-gray-300' }}">
            Dataset
          </a>

          <a href="/organisasi"
            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm
        {{ request()->is('organisasi*')
            ? 'border-red-600 font-semibold text-gray-900'
            : 'border-transparent font-medium text-gray-500 hover:text-gray-900 hover:border-gray-300' }}">
            Organisasi
          </a>
        </nav>

        <!-- Desktop Search -->
        <div class="hidden md:flex items-center">
          <form method="GET" action="{{ route('datasets.search') }}" class="relative w-64">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <input type="search" name="query"
              class="block w-full pl-10 pr-16 py-2 border border-gray-200 rounded-lg leading-5 bg-gray-50 placeholder-gray-500 focus:outline-none focus:bg-white focus:border-red-500 sm:text-sm transition duration-150 ease-in-out"
              placeholder="Pencarian">
          </form>
        </div>

        <!-- Tombol Burger Mobile -->
        <div class="flex items-center md:hidden">
          <button type="button" @click="open = !open"
            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-red-500"
            :aria-expanded="open.toString()">
            <span class="sr-only">Buka menu utama</span>
            <!-- Ikon Burger (tampil saat menu ditutup) -->
            <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <!-- Ikon Silang / Close (tampil saat menu terbuka) -->
            <svg x-show="open" style="display: none;" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
              stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Menu Panel -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
      x-transition:leave-end="opacity-0 -translate-y-2" style="display: none;"
      class="md:hidden border-t border-gray-100 bg-white">

      <div class="pt-2 pb-3 space-y-1">
        <a href="/"
          class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium
        {{ request()->is('/')
            ? 'bg-red-50 border-red-600 text-red-700'
            : 'border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700' }}">
          Beranda
        </a>

        <a href="/dataset"
          class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium
        {{ request()->is('dataset*')
            ? 'bg-red-50 border-red-600 text-red-700'
            : 'border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700' }}">
          Dataset
        </a>

        <a href="/organisasi"
          class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium
        {{ request()->is('organisasi*')
            ? 'bg-red-50 border-red-600 text-red-700'
            : 'border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700' }}">
          Organisasi
        </a>
      </div>
    </div>
  </header>

  <main class="max-w-7xl mx-auto py-8">
    @yield('content')
  </main>

  <footer class="bg-slate-100 text-slate-600 pt-16 pb-8 border-t border-slate-300">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-12">

        <div class="lg:col-span-6 flex flex-col items-start">
          <div class="flex items-center gap-6 mb-6 flex-wrap">
            <div class="flex items-center gap-2">
              <img src="https://karimunkab.go.id/assets/images/logo_kab.png" class="w-14 h-auto" alt="">
              <div class="flex-shrink-0 grid -space-y-1">
                <span class="text-orange-600 font-extrabold text-2xl tracking-tighter">SATUDATA</span>
                <span class="text-orange-800 text-sm">KABUPATEN KARIMUN</span>
              </div>
            </div>

            <div class="hidden sm:block h-16 w-px bg-blue-400 opacity-50"></div>

            <div class="flex items-center gap-3">
              <img src="https://data.go.id/images/logo.png" class="w-24 h-auto" alt="">
            </div>
          </div>

          <p class="text-slate-600 text-sm md:text-base leading-relaxed max-w-md">
            Platform data terpadu yang mengintegrasikan informasi sektoral di pemerintahan Kabupaten Karimun
          </p>
        </div>

        <div class="lg:col-span-3">
          <h4 class="text-lg font-bold mb-5">Quick Akses</h4>
          <ul class="space-y-3">
            <li>
              <a href="/" class="text-slate-600 hover:text-orange-600 transition-colors text-sm">Beranda</a>
            </li>
            <li>
              <a href="/dataset" class="text-slate-600 hover:text-orange-600 transition-colors text-sm">Dataset</a>
            </li>
            <li>
              <a href="/organisasi"
                class="text-slate-600 hover:text-orange-600 transition-colors text-sm">Organisasi</a>
            </li>
            <li>
              <a href="/dokumentasi-api"
                class="text-slate-600 hover:text-orange-600 transition-colors text-sm">Dokumentasi API</a>
            </li>
          </ul>
        </div>

        <div class="lg:col-span-3">
          <h4 class="text-lg font-bold mb-5">Media Sosial</h4>
          <div class="flex gap-3">
            {{-- tiktok --}}
            <a href="https://www.tiktok.com/@diskominfo_karimun" target="_blank"
              class="w-10 h-10 rounded-full bg-slate-700/80 hover:bg-slate-700 flex items-center justify-center transition-colors">
              <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
              </svg>
            </a>
            {{-- facebook --}}
            <a href="https://www.facebook.com/p/Diskominfo-Kabupaten-Karimun-61574593601997/" target="_blank"
              class="w-10 h-10 rounded-full bg-slate-700/80 hover:bg-slate-700 flex items-center justify-center transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                stroke-linejoin="round" class="w-6 h-6 text-white">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
              </svg>
            </a>
            {{-- Instagram --}}
            <a href="https://www.instagram.com/diskominfo_karimun/" target="_blank"
              class="w-10 h-10 rounded-full bg-slate-700/80 hover:bg-slate-700 flex items-center justify-center transition-colors">
              <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
              </svg>
            </a>
          </div>
        </div>

      </div>

      <div class="mt-12 pt-8 border-t border-slate-300 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-sm text-slate-600 text-center md:text-left">
          Diskominfo © 2025 Pemerintah Kabupaten Karimun. All rights reserved.
        </p>
        <div class="flex items-center gap-6">
          <a href="#" class="text-sm text-slate-600 hover:text-orange-600 transition-colors">Kebijakan
            Privasi</a>
          <a href="#" class="text-sm text-slate-600 hover:text-orange-600 transition-colors">Syarat &
            Ketentuan</a>
        </div>
      </div>

    </div>
  </footer>
</body>

</html>
