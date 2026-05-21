@extends('layouts.app')

@section('content')
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-white min-h-screen text-zinc-950">

    <div class="mb-8 border-b border-zinc-200 pb-6">
      <h1 class="text-3xl font-bold tracking-tight mb-1.5">
        Dataset
      </h1>
      <p class="text-sm text-zinc-500">
        Temukan dan unduh berbagai dataset terbuka dari seluruh instansi pemerintah.
      </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8 items-start">

      <div class="flex-1 w-full order-2 lg:order-1 space-y-6">

        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
          <div class="text-sm font-medium text-zinc-500">
            Menampilkan <span class="text-zinc-950 font-semibold">{{ $datasets->total() }}</span> hasil
          </div>

          <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <form class="relative w-full sm:w-64" method="GET" action="{{ route('datasets.search') }}">
              <svg class="absolute left-2.5 top-2.5 h-4 w-4 text-zinc-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
              {{-- TODO: later --}}
              {{-- Pencarian ketika filter aktif hanya pada data yang difilter --}}
              <input type="text"
                class="flex h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 py-1 pl-9 text-sm shadow-sm transition-colors placeholder:text-zinc-500 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950"
                placeholder="Cari dataset..." name="query" value="{{ request('query') }}">
              {{-- button for clear search --}}
              @if (request('query'))
                <a href="{{ route('datasets.index') }}"
                  class="absolute right-2.5 top-2.5 h-4 w-4 text-zinc-500 hover:text-zinc-900 transition-colors">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </a>
              @endif
            </form>
          </div>
        </div>

        <div class="space-y-4">

          @foreach ($datasets as $dataset)
            <div
              class="rounded-lg border border-zinc-200 bg-white text-zinc-950 shadow-sm transition-all hover:bg-zinc-50/50 p-5">
              <div class="flex flex-col gap-3">
                <div class="flex justify-between items-start gap-4">
                  <a href="/dataset/{{ $dataset->skpd->slug }}/{{ $dataset->slug }}"
                    class="text-base font-semibold hover:underline leading-tight">
                    {{ Str::limit($dataset->title, 70) }}
                  </a>
                  <span
                    class="inline-flex items-center rounded-full border border-zinc-200 px-2.5 py-0.5 text-xs font-semibold text-zinc-900 transition-colors whitespace-nowrap">
                    {{ $dataset->tags[0]['name'] ?? 'Tidak Diketahui' }}
                  </span>
                </div>

                <div class="flex flex-wrap justify-between items-end gap-4 mt-1">
                  <div class="flex gap-1.5">
                    {{-- Format File --}}
                    @foreach ($dataset->sources as $source)
                      <span
                        class="inline-flex items-center rounded-md border border-zinc-200 bg-zinc-100 px-2 py-0.5 text-[10px] font-semibold text-zinc-900 hover:bg-zinc-100/80">
                        {{ strtoupper($source['format']) }}
                      </span>
                    @endforeach
                    {{-- TODO: terapkan style yang berbeda pada format file yang berbeda --}}
                    {{-- <span
                      class="inline-flex items-center rounded-md border border-transparent bg-zinc-900 px-2 py-0.5 text-[10px] font-semibold text-zinc-50 shadow hover:bg-zinc-900/80">
                      XLS
                    </span>
                    <span
                      class="inline-flex items-center rounded-md border border-zinc-200 bg-zinc-100 px-2 py-0.5 text-[10px] font-semibold text-zinc-900 hover:bg-zinc-100/80">
                      CSV
                    </span> --}}
                  </div>
                  <div class="text-sm text-zinc-500 flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                      </path>
                    </svg>
                    {{ $dataset->skpd->name }}
                  </div>
                </div>
              </div>
            </div>
          @endforeach
          {{-- 
          <div
            class="rounded-lg border border-zinc-200 bg-white text-zinc-950 shadow-sm transition-all hover:bg-zinc-50/50 p-5">
            <div class="flex flex-col gap-3">
              <div class="flex justify-between items-start gap-4">
                <a href="#" class="text-base font-semibold hover:underline leading-tight">
                  Indeks Pembangunan Manusia (IPM) Tingkat Kabupaten/Kota
                </a>
                <span
                  class="inline-flex items-center rounded-full border border-zinc-200 px-2.5 py-0.5 text-xs font-semibold text-zinc-900 transition-colors whitespace-nowrap">
                  Kependudukan
                </span>
              </div>
              <div class="flex flex-wrap justify-between items-end gap-4 mt-1">
                <div class="flex gap-1.5">
                  <span
                    class="inline-flex items-center rounded-md border border-zinc-200 bg-white px-2 py-0.5 text-[10px] font-semibold text-zinc-900 shadow-sm">
                    PDF
                  </span>
                  <span
                    class="inline-flex items-center rounded-md border border-transparent bg-zinc-900 px-2 py-0.5 text-[10px] font-semibold text-zinc-50 shadow hover:bg-zinc-900/80">
                    XLS
                  </span>
                </div>
                <div class="text-sm text-zinc-500 flex items-center gap-1.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                  </svg>
                  Badan Pusat Statistik
                </div>
              </div>
            </div>
          </div>

          <div
            class="rounded-lg border border-zinc-200 bg-white text-zinc-950 shadow-sm transition-all hover:bg-zinc-50/50 p-5">
            <div class="flex flex-col gap-3">
              <div class="flex justify-between items-start gap-4">
                <a href="#" class="text-base font-semibold hover:underline leading-tight">
                  Data Jumlah Fasilitas Kesehatan dan Tenaga Medis Provinsi
                </a>
                <span
                  class="inline-flex items-center rounded-full border border-zinc-200 px-2.5 py-0.5 text-xs font-semibold text-zinc-900 transition-colors whitespace-nowrap">
                  Kesehatan
                </span>
              </div>
              <div class="flex flex-wrap justify-between items-end gap-4 mt-1">
                <div class="flex gap-1.5">
                  <span
                    class="inline-flex items-center rounded-md border border-zinc-200 bg-zinc-100 px-2 py-0.5 text-[10px] font-semibold text-zinc-900 hover:bg-zinc-100/80">
                    CSV
                  </span>
                </div>
                <div class="text-sm text-zinc-500 flex items-center gap-1.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                  </svg>
                  Dinas Kesehatan
                </div>
              </div>
            </div>
          </div> --}}

        </div>

        <div class="mt-8 flex justify-end">

          <div class="flex items-center space-x-2">

            {{-- Previous --}}
            @if ($datasets->onFirstPage())
              <span
                class="inline-flex items-center justify-center rounded-md text-sm font-medium h-9 w-9 border border-zinc-200 opacity-50 cursor-not-allowed">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M8.84182 3.13514C9.04327 3.32401 9.05348 3.64042 8.86462 3.84188L5.43521 7.49991L8.86462 11.1579C9.05348 11.3594 9.04327 11.6758 8.84182 11.8647C8.64036 12.0535 8.32394 12.0433 8.13508 11.8419L4.38508 7.84188C4.20477 7.64955 4.20477 7.35027 4.38508 7.15794L8.13508 3.15794C8.32394 2.95648 8.64036 2.94628 8.84182 3.13514Z"
                    fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
              </span>
            @else
              <a href="{{ $datasets->previousPageUrl() }}"
                class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors hover:bg-zinc-100 hover:text-zinc-900 h-9 w-9 border border-zinc-200">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M8.84182 3.13514C9.04327 3.32401 9.05348 3.64042 8.86462 3.84188L5.43521 7.49991L8.86462 11.1579C9.05348 11.3594 9.04327 11.6758 8.84182 11.8647C8.64036 12.0535 8.32394 12.0433 8.13508 11.8419L4.38508 7.84188C4.20477 7.64955 4.20477 7.35027 4.38508 7.15794L8.13508 3.15794C8.32394 2.95648 8.64036 2.94628 8.84182 3.13514Z"
                    fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
              </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($datasets->getUrlRange(1, $datasets->lastPage()) as $page => $url)
              @if ($page == $datasets->currentPage())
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
            @if ($datasets->hasMorePages())
              <a href="{{ $datasets->nextPageUrl() }}"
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

      </div>

      <aside class="w-full lg:w-64 shrink-0 order-1 lg:order-2">
        <form action="{{ route('datasets.filter') }}" method="GET" class="sticky top-24 space-y-6">

          @if (request('query'))
            <input type="hidden" name="query" value="{{ request('query') }}">
          @endif

          <div>
            <h4 class="text-sm font-semibold text-zinc-950 mb-3">
              Organisasi (OPD)
            </h4>
            <div class="space-y-2.5">
              @foreach ($skpdList as $skpd)
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input type="checkbox" name="skpd[]" value="{{ $skpd->id }}" @checked(in_array($skpd->id, request('skpd', [])))
                    class="h-4 w-4 shrink-0 rounded-[4px] border border-zinc-300 bg-white text-zinc-900 focus:ring-1 focus:ring-zinc-950 focus:ring-offset-0 transition-all">
                  <span class="text-sm text-zinc-600 group-hover:text-zinc-950 transition-colors">
                    {{ $skpd->alias }} ({{ $skpd->datasets_count }})
                  </span>
                </label>
              @endforeach
            </div>
          </div>

          <hr class="border-zinc-200">

          <div>
            <h4 class="text-sm font-semibold text-zinc-950 mb-3">
              Topik
            </h4>
            <div class="space-y-2.5">
              @foreach ($tags as $tag)
                <label class="flex items-center gap-2 cursor-pointer group">
                  <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, request('tags', [])))
                    class="h-4 w-4 shrink-0 rounded-[4px] border border-zinc-300 bg-white text-zinc-900 focus:ring-1 focus:ring-zinc-950 focus:ring-offset-0 transition-all">
                  <span class="text-sm text-zinc-600 group-hover:text-zinc-950 transition-colors">
                    {{ $tag->name }} ({{ $tag->datasets_count }})
                  </span>
                </label>
              @endforeach

            </div>
          </div>

          <hr class="border-zinc-200">

          <div>
            <h4 class="text-sm font-semibold text-zinc-950 mb-3">
              Tahun Rilis
            </h4>
            <div class="grid grid-cols-2 gap-2">
              @foreach ($years as $year)
                <label
                  class="flex items-center justify-center py-1.5 px-3 border border-zinc-200 rounded-md cursor-pointer hover:bg-zinc-100 transition-colors has-[:checked]:border-zinc-950 has-[:checked]:bg-zinc-950 has-[:checked]:text-zinc-50 text-sm font-medium text-zinc-600 shadow-sm">
                  <input type="checkbox" name="years[]" value="{{ $year }}" class="sr-only"
                    @checked(in_array($year, request('years', [])))>
                  <span>{{ $year }}</span>
                </label>
              @endforeach
              {{-- <label
                class="flex items-center justify-center py-1.5 px-3 border border-zinc-200 rounded-md cursor-pointer hover:bg-zinc-100 transition-colors has-[:checked]:border-zinc-950 has-[:checked]:bg-zinc-950 has-[:checked]:text-zinc-50 text-sm font-medium text-zinc-600 shadow-sm">
                <input type="checkbox" class="sr-only">
                <span>2024</span>
              </label> --}}

            </div>
          </div>

          <div class="pt-2">
            <button type="submit"
              class="inline-flex w-full items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-zinc-50 shadow transition-colors hover:bg-zinc-900/90 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950">
              Terapkan
            </button>
            <a href="{{ route('datasets.index', request()->only('query')) }}"
              class="inline-flex w-full mt-2 items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium shadow-sm transition-colors hover:bg-zinc-100 hover:text-zinc-900 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 text-center text-zinc-900">
              Reset Filter
            </a>
          </div>

        </form>
      </aside>

    </div>
  </section>
@endsection
