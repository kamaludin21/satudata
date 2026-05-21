@extends('layouts.app')

@section('content')
  <div
    class="relative bg-[#f8f9fc] rounded-3xl p-6 md:p-12 lg:p-20 overflow-hidden flex flex-col lg:flex-row items-center gap-12">

    <div class="absolute top-0 left-0 w-64 h-full opacity-20 pointer-events-none hidden md:block">
      <svg viewBox="0 0 200 400" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="0" cy="150" r="100" stroke="#e0e0e0" stroke-width="1" />
        <circle cx="0" cy="150" r="140" stroke="#e0e0e0" stroke-width="1" />
        <path d="M-50 150 L50 150 M0 100 L0 200" stroke="#e0e0e0" stroke-width="1" />
      </svg>
    </div>

    <div class="flex-1 z-10 w-full">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-gray-100 mb-8">
        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
          </path>
        </svg>
        <span class="text-xs font-semibold text-gray-700">Bagian dari Ekosistem Digital Indonesia</span>
      </div>

      <p class="text-lg text-gray-800 mb-2 font-medium">Selamat Datang di</p>
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-[1.1] mb-6">
        Satu Data<br> Kabupaten Karimun
      </h1>

      <p class="text-base md:text-lg text-gray-600 max-w-lg mb-8 leading-relaxed">
        Data statistik sektoral dari pemerintah <span class="font-semibold italic text-orange-600">Kabupaten
          Karimun</span> untuk Kamu!
      </p>

      <div class="flex flex-col sm:flex-row gap-4">
        <a href="#"
          class="inline-flex justify-center items-center px-6 py-3.5 border border-gray-300 shadow-sm text-sm font-semibold rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
          Lihat Instalasi
        </a>
        <a href="#"
          class="inline-flex justify-center items-center px-6 py-3.5 border border-transparent text-sm font-semibold rounded-lg text-white bg-[#111111] hover:bg-black transition-colors shadow-md">
          Lihat Dokumentasi
        </a>
      </div>
    </div>

    <div class="flex-1 relative w-full h-[400px] hidden lg:block z-10">
      <div
        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white p-4 rounded-2xl shadow-xl w-[320px] border border-gray-100 z-20">
        <div class="grid grid-cols-4 gap-2">
          <div class="h-12 bg-red-600 rounded-t-lg rounded-bl-lg"></div>
          <div class="h-12 bg-blue-900 rounded-sm"></div>
          <div class="h-12 bg-red-500 rounded-sm"></div>
          <div class="h-12 bg-red-400 rounded-tr-lg rounded-br-lg"></div>
          <div class="h-12 bg-gray-100 rounded-tl-lg rounded-bl-lg"></div>
          <div class="h-12 bg-gray-200 rounded-sm"></div>
          <div class="h-12 bg-gray-300 rounded-sm"></div>
          <div class="h-12 bg-gray-400 rounded-tr-lg rounded-br-lg"></div>
          <div class="h-12 bg-gray-900 rounded-tl-lg rounded-bl-lg"></div>
          <div class="h-12 bg-gray-800 rounded-sm"></div>
          <div class="h-12 bg-gray-700 rounded-sm"></div>
          <div class="h-12 bg-gray-600 rounded-tr-lg rounded-br-lg"></div>
        </div>
      </div>

      <div
        class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-4 rounded-xl shadow-lg border border-gray-50 w-56 z-30">
        <div class="grid grid-cols-5 gap-3 text-gray-500">
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
          <div class="w-5 h-5 bg-gray-200 rounded-sm"></div>
        </div>
      </div>

      <div
        class="absolute top-24 -left-8 bg-white p-3 rounded-xl shadow-lg border border-gray-50 flex gap-2 items-center z-30">
        <div class="w-8  h-8 rounded border border-gray-200 flex items-center justify-center text-xs text-gray-400">0%
        </div>
        <div
          class="w-10 h-8 rounded border-2 border-blue-500 flex items-center justify-center text-xs font-semibold text-blue-600 bg-blue-50">
          25%</div>
        <div
          class="w-10 h-8 rounded border border-gray-200 flex items-center justify-center text-xs text-gray-600 font-medium">
          50%</div>
        <div
          class="w-10 h-8 rounded border border-gray-200 flex items-center justify-center text-xs text-white bg-slate-900">
          75%</div>
        <div
          class="w-10 h-8 rounded border border-gray-200 flex items-center justify-center text-xs text-white bg-blue-500">
          100%</div>
      </div>

      <div class="absolute bottom-4 right-12 bg-white p-5 rounded-2xl shadow-xl border border-gray-100 w-64 z-30">
        <p class="text-xs text-gray-500 font-medium mb-1">Total dataset tersedia</p>
        <h3 class="text-2xl font-bold text-gray-900">124.000</h3>
        <p class="text-xs text-green-500 font-medium mt-1 flex items-center gap-1">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
          </svg>
          294 data baru
        </p>
        <div
          class="mt-4 h-12 w-full bg-gradient-to-t from-purple-100 to-transparent relative overflow-hidden rounded-b-lg">
          <svg class="absolute bottom-0 w-full" viewBox="0 0 100 40" preserveAspectRatio="none">
            <path d="M0 40 Q 25 10, 50 30 T 100 10 L 100 40 Z" fill="rgba(168, 85, 247, 0.4)" />
            <path d="M0 40 Q 25 10, 50 30 T 100 10" fill="none" stroke="#a855f7" stroke-width="2" />
          </svg>
        </div>
      </div>
    </div>
  </div>
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">

    <div class="text-center max-w-4xl mx-auto mb-10">
      <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">
        Data dari Setiap Instansi
      </h2>
      <p class="text-base md:text-lg text-gray-600 mb-6 leading-relaxed">
        Data yang dilahirkan oleh setiap instansi yang telah diverifikasi oleh tim satu data
      </p>
      <p class="text-sm md:text-base text-gray-500">
        Pilih instansi untuk melihat data lainnya.
      </p>
    </div>

    <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-10">
      <span class="text-sm font-semibold text-gray-900">Pilih Instansi</span>

      <div class="flex p-1 space-x-1 bg-gray-50 border border-gray-100 rounded-lg overflow-x-auto w-full sm:w-auto">
        @foreach ($skpdList as $index => $skpd)
          {{-- Tambahkan parameter target id "skpd-{{ $skpd->id }}" pada onclick --}}
          <button onclick="changeTab(this, 'skpd-{{ $skpd->id }}')"
            class="tab-btn px-5 py-2 text-sm rounded-md transition-all whitespace-nowrap 
            {{ $index === 0 ? 'active font-semibold bg-white border border-blue-600 shadow-sm text-gray-900' : 'font-medium text-gray-600 border border-transparent hover:text-gray-900 hover:bg-gray-200' }}">
            {{ $skpd->alias ?? $skpd->name }}
          </button>
        @endforeach
      </div>
    </div>

    <div class="border-[3px] border-gray-100 rounded-2xl p-4 sm:p-6 lg:p-8 bg-white shadow-sm">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">

        <div
          class="border border-gray-200 rounded-xl p-2 md:p-6 flex flex-col justify-between gap-4 bg-white divide-y-2 divide-dashed divide-gray-200">
          @foreach ($skpdList as $index => $skpd)
            {{-- Beri ID unik dan sembunyikan semua tab kecuali tab index 0 (pertama) --}}
            <div id="skpd-{{ $skpd->id }}" class="dataset-list-container divide-y-2 divide-dashed divide-gray-200"
              style="{{ $index === 0 ? '' : 'display: none;' }}">

              @forelse ($skpd->datasets as $dataset)
                <div class="py-4 first:pt-0 last:pb-0">
                  <p class="text-base font-medium text-gray-900">{{ $dataset->title }}</p>
                  <p class="text-xs text-gray-500">{{ $dataset->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                  <div class="flex items-center justify-between mt-2">
                    {{-- Menampilkan tag/topik pertama, atau teks default 'Umum' jika tidak ada tag --}}
                    <span
                      class="inline-block px-2 py-1 text-xs font-medium bg-orange-50 text-orange-700 rounded-sm capitalize">
                      {{ $dataset->tags->first()->name ?? 'Umum' }}
                    </span>
                    <a href="{{ route('datasets.show', ['orgs' => $skpd->slug, 'slug' => $dataset->slug]) }}"
                      class="text-orange-600 hover:text-orange-800 text-sm font-medium">Lihat Detail</a>
                  </div>
                </div>
              @empty
                <div class="py-8 text-center text-sm text-gray-500">
                  Belum ada dataset yang diunggah oleh instansi ini.
                </div>
              @endforelse

            </div>
          @endforeach
          {{-- List data masing-masing instansi ketika tab aktif --}}
          {{-- <div class="pb-4">
            <p class="text-base font-medium text-gray-900">Nilai Indeks SPBE Kabupaten Tuban Tahun 2022</p>
            <p class="text-xs text-gray-500">15 Januari 2024, 09:30 WIB</p>
            <div class="flex items-center justify-between mt-2">
              <span
                class="inline-block px-2 py-1 text-xs font-medium bg-orange-50 text-orange-700 rounded-sm capitalize">Pemerintahan</span>
              <a href="/dataset/detail" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Lihat
                Detail</a>
            </div>
          </div>
          <div class="pb-4">
            <p class="text-base font-medium text-gray-900">Nilai Indeks SPBE Kabupaten Tuban Tahun 2022</p>
            <p class="text-xs text-gray-500">15 Januari 2024, 09:30 WIB</p>
            <div class="flex items-center justify-between mt-2">
              <span
                class="inline-block px-2 py-1 text-xs font-medium bg-orange-50 text-orange-700 rounded-sm capitalize">Pemerintahan</span>
              <a href="/dataset/detail" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Lihat
                Detail</a>
            </div>
          </div>
          <div class="pb-4">
            <p class="text-base font-medium text-gray-900">Nilai Indeks SPBE Kabupaten Tuban Tahun 2022</p>
            <p class="text-xs text-gray-500">15 Januari 2024, 09:30 WIB</p>
            <div class="flex items-center justify-between mt-2">
              <span
                class="inline-block px-2 py-1 text-xs font-medium bg-orange-50 text-orange-700 rounded-sm capitalize">Pemerintahan</span>
              <a href="/dataset/detail" class="text-orange-600 hover:text-orange-800 text-sm font-medium">Lihat
                Detail</a>
            </div>
          </div> --}}
        </div>

        <div class="border border-gray-200 rounded-xl p-6 md:p-8 bg-white">
          <h3 class="text-xl font-bold text-center text-gray-900 mb-8">Grafik Distribusi Dataset</h3>

          {{-- make coming soon --}}
          <div class="flex flex-col items-center gap-4 py-16">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
              stroke="currentColor" class="w-16 h-16 text-gray-300">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M14.25 9.75 16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />
            </svg>

            <p class="text-sm text-gray-500">Fitur ini sedang dalam pengembangan</p>
            {{-- <div class="flex flex-col sm:flex-row items-center gap-8">

            <div class="relative w-48 h-48 sm:w-56 sm:h-56 shrink-0 rounded-full"
              style="background: conic-gradient(
                            #1e5b99 0% 15%,     /* Auditor */
                            #3074b4 15% 35%,    /* Admin Ops */
                            #184675 35% 50%,    /* Delivery */
                            #5a9bd4 50% 100%    /* Pengelola Produk */
                         );">
            </div>

            <div class="w-full space-y-4">
              <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-3">
                  <span class="w-4 h-4 bg-[#3074b4] rounded-sm"></span>
                  <span class="text-gray-600 font-medium">Admin Operasional</span>
                </div>
                <span class="text-gray-900 font-semibold">10%</span>
              </div>

              <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-3">
                  <span class="w-4 h-4 bg-[#5a9bd4] rounded-sm"></span>
                  <span class="text-gray-600 font-medium">Pengelola Produk</span>
                </div>
                <span class="text-gray-900 font-semibold">20%</span>
              </div>

              <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-3">
                  <span class="w-4 h-4 bg-[#1e5b99] rounded-sm"></span>
                  <span class="text-gray-600 font-medium">Auditor</span>
                </div>
                <span class="text-gray-900 font-semibold">5%</span>
              </div>

              <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-3">
                  <span class="w-4 h-4 bg-[#184675] rounded-sm"></span>
                  <span class="text-gray-600 font-medium">Delivery / Implementasi</span>
                </div>
                <span class="text-gray-900 font-semibold">10%</span>
              </div>
            </div>

          </div> --}}
          </div>

        </div>
      </div>
  </section>

  <script>
    function changeTab(element, targetId) {
      // 1. Ubah Styling Tab Button
      const tabs = document.querySelectorAll('.tab-btn');
      tabs.forEach(tab => {
        tab.classList.remove('active', 'font-semibold', 'bg-white', 'border-blue-600', 'shadow-sm', 'text-gray-900');
        tab.classList.add('font-medium', 'text-gray-600', 'border-transparent');
      });
      element.classList.remove('font-medium', 'text-gray-600', 'border-transparent');
      element.classList.add('active', 'font-semibold', 'bg-white', 'border-blue-600', 'shadow-sm', 'text-gray-900');

      // 2. Tampilkan List Konten yang Sesuai
      const lists = document.querySelectorAll('.dataset-list-container');
      lists.forEach(list => {
        list.style.display = 'none'; // Sembunyikan semua list
      });

      // Tampilkan list yang id-nya sesuai dengan parameter yang diklik
      document.getElementById(targetId).style.display = 'block';
    }
  </script>
@endsection
