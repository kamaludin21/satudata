@extends('layouts.app')

@section('content')
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
      <div class="max-w-2xl">
        <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight mb-3">
          Organisasi Perangkat Daerah
        </h1>
        <p class="text-base text-gray-600 leading-relaxed">
          Jelajahi dan temukan berbagai dataset yang dipublikasikan berdasarkan masing-masing Satuan Kerja Perangkat
          Daerah (SKPD).
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($skpds as $skpd)
        <a href="/organisasi/{{ $skpd->slug }}"
          class="group block bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
          <div class="flex items-start gap-4">
            <div
              class="w-14 h-14 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-7 h-7">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
              </svg>

            </div>
            <div class="flex-1">
              <h3
                class="text-base font-semibold text-gray-900 group-hover:text-blue-700 transition-colors line-clamp-2 leading-snug mb-3">
                {{ $skpd->name }}
              </h3>
              <div
                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700">
                <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                {{ $skpd->datasets_count }} Dataset
              </div>
            </div>
          </div>
        </a>
      @endforeach
      {{-- <a href="/organisasi/detail"
        class="group block bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-start gap-4">
          <div
            class="w-14 h-14 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
              </path>
            </svg>
          </div>
          <div class="flex-1">
            <h3
              class="text-base font-semibold text-gray-900 group-hover:text-blue-700 transition-colors line-clamp-2 leading-snug mb-3">
              Dinas Komunikasi, Informatika, Statistik dan Persandian
            </h3>
            <div
              class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700">
              <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
              142 Dataset
            </div>
          </div>
        </div>
      </a>

      <a href="/organisasi/detail"
        class="group block bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-start gap-4">
          <div
            class="w-14 h-14 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
              </path>
            </svg>
          </div>
          <div class="flex-1">
            <h3
              class="text-base font-semibold text-gray-900 group-hover:text-indigo-700 transition-colors line-clamp-2 leading-snug mb-3">
              Badan Perencanaan Pembangunan Daerah
            </h3>
            <div
              class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700">
              <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
              215 Dataset
            </div>
          </div>
        </div>
      </a> --}}

      {{-- <a href="/organisasi/dinkes"
        class="group block bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-start gap-4">
          <div
            class="w-14 h-14 rounded-xl bg-red-50 text-red-500 flex items-center justify-center shrink-0 group-hover:bg-red-500 group-hover:text-white transition-colors">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
              </path>
            </svg>
          </div>
          <div class="flex-1">
            <h3
              class="text-base font-semibold text-gray-900 group-hover:text-red-600 transition-colors line-clamp-2 leading-snug mb-3">
              Dinas Kesehatan
            </h3>
            <div
              class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700">
              <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
              89 Dataset
            </div>
          </div>
        </div>
      </a>

      <a href="/organisasi/disdik"
        class="group block bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-start gap-4">
          <div
            class="w-14 h-14 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center shrink-0 group-hover:bg-yellow-500 group-hover:text-white transition-colors">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
              </path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7"></path>
            </svg>
          </div>
          <div class="flex-1">
            <h3
              class="text-base font-semibold text-gray-900 group-hover:text-yellow-700 transition-colors line-clamp-2 leading-snug mb-3">
              Dinas Pendidikan dan Kebudayaan
            </h3>
            <div
              class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700">
              <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
              156 Dataset
            </div>
          </div>
        </div>
      </a>

      <a href="/organisasi/disdukcapil"
        class="group block bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-start gap-4">
          <div
            class="w-14 h-14 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 group-hover:bg-teal-600 group-hover:text-white transition-colors">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
              </path>
            </svg>
          </div>
          <div class="flex-1">
            <h3
              class="text-base font-semibold text-gray-900 group-hover:text-teal-700 transition-colors line-clamp-2 leading-snug mb-3">
              Dinas Kependudukan dan Pencatatan Sipil
            </h3>
            <div
              class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700">
              <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
              45 Dataset
            </div>
          </div>
        </div>
      </a>

      <a href="/organisasi/pupr"
        class="group block bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-xl hover:border-blue-300 hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-start gap-4">
          <div
            class="w-14 h-14 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 group-hover:bg-orange-500 group-hover:text-white transition-colors">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
              </path>
            </svg>
          </div>
          <div class="flex-1">
            <h3
              class="text-base font-semibold text-gray-900 group-hover:text-orange-700 transition-colors line-clamp-2 leading-snug mb-3">
              Dinas Pekerjaan Umum dan Penataan Ruang
            </h3>
            <div
              class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-700">
              <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
              78 Dataset
            </div>
          </div>
        </div>
      </a> --}}

    </div>

    <div class="mt-12 flex justify-center">

      <div class="flex items-center space-x-2">

        {{-- Previous --}}
        @if ($skpds->onFirstPage())
          <span
            class="inline-flex items-center justify-center rounded-md text-sm font-medium h-9 w-9 border border-zinc-200 opacity-50 cursor-not-allowed">
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M8.84182 3.13514C9.04327 3.32401 9.05348 3.64042 8.86462 3.84188L5.43521 7.49991L8.86462 11.1579C9.05348 11.3594 9.04327 11.6758 8.84182 11.8647C8.64036 12.0535 8.32394 12.0433 8.13508 11.8419L4.38508 7.84188C4.20477 7.64955 4.20477 7.35027 4.38508 7.15794L8.13508 3.15794C8.32394 2.95648 8.64036 2.94628 8.84182 3.13514Z"
                fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
            </svg>
          </span>
        @else
          <a href="{{ $skpds->previousPageUrl() }}"
            class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-zinc-100 hover:text-zinc-900 h-9 w-9 border border-zinc-200">
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M8.84182 3.13514C9.04327 3.32401 9.05348 3.64042 8.86462 3.84188L5.43521 7.49991L8.86462 11.1579C9.05348 11.3594 9.04327 11.6758 8.84182 11.8647C8.64036 12.0535 8.32394 12.0433 8.13508 11.8419L4.38508 7.84188C4.20477 7.64955 4.20477 7.35027 4.38508 7.15794L8.13508 3.15794C8.32394 2.95648 8.64036 2.94628 8.84182 3.13514Z"
                fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
            </svg>
          </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($skpds->getUrlRange(1, $skpds->lastPage()) as $page => $url)
          @if ($page == $skpds->currentPage())
            <span
              class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors h-9 w-9 border border-zinc-200 bg-zinc-100">
              {{ $page }}
            </span>
          @else
            <a href="{{ $url }}"
              class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-zinc-100 hover:text-zinc-900 h-9 w-9">
              {{ $page }}
            </a>
          @endif
        @endforeach

        {{-- Next --}}
        @if ($skpds->hasMorePages())
          <a href="{{ $skpds->nextPageUrl() }}"
            class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-zinc-100 hover:text-zinc-900 h-9 w-9 border border-zinc-200">
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M6.1584 3.13508C5.95694 3.32394 5.94673 3.64036 6.1356 3.84182L9.565 7.49985L6.1356 11.1579C5.94673 11.3593 5.95694 11.6758 6.1584 11.8646C6.35985 12.0535 6.67627 12.0433 6.86513 11.8418L10.6151 7.84182C10.7954 7.6495 10.7954 7.3502 10.6151 7.15788L6.86513 3.15788C6.67627 2.95642 6.35985 2.94622 6.1584 3.13508Z"
                fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
            </svg>
          </a>
        @else
          <span
            class="inline-flex items-center justify-center rounded-md text-sm font-medium h-9 w-9 border border-zinc-200 opacity-50 cursor-not-allowed">
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M6.1584 3.13508C5.95694 3.32394 5.94673 3.64036 6.1356 3.84182L9.565 7.49985L6.1356 11.1579C5.94673 11.3593 5.95694 11.6758 6.1584 11.8646C6.35985 12.0535 6.67627 12.0433 6.86513 11.8418L10.6151 7.84182C10.7954 7.6495 10.7954 7.3502 10.6151 7.15788L6.86513 3.15788C6.67627 2.95642 6.35985 2.94622 6.1584 3.13508Z"
                fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
            </svg>
          </span>
        @endif

      </div>
    </div>
  </section>
@endsection
