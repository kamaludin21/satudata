@extends('layouts.app')

@section('content')
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-white min-h-screen font-sans text-zinc-950">

    <div class="mb-10 rounded-xl border border-zinc-200 bg-zinc-50/50 p-6 sm:p-8">
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
        <div
          class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-white shadow-sm">
          <svg class="h-10 w-10 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
            </path>
          </svg>
        </div>

        <div class="flex-1 space-y-2">
          <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-950 leading-tight">
            {{ $skpd->name }} ({{ $skpd->alias }})
          </h1>
          <p class="text-sm text-zinc-500 max-w-2xl leading-relaxed">
            {{ $skpd->description }}
          </p>
          <div class="flex items-center gap-4 pt-2">
            <span class="inline-flex items-center text-xs font-medium text-zinc-600">
              <svg class="mr-1.5 h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                </path>
              </svg>
              {{ $skpd->website ?? 'Belum ada alamat website' }}
            </span>
            <span class="inline-flex items-center text-xs font-medium text-zinc-600">
              <svg class="mr-1.5 h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4">
                </path>
              </svg>
              {{ $skpd->datasets_count }} Dataset
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="mb-8 border-b border-zinc-200"></div>

    <div class="flex flex-col lg:flex-row gap-8 items-start">

      <div class="flex-1 w-full order-2 lg:order-1 space-y-6">

        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
          <div class="text-sm font-medium text-zinc-500">
            Menampilkan <span class="text-zinc-950 font-semibold">{{ $datasets->total() }}</span> hasil
          </div>

          <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <form class="relative w-full sm:w-64" method="GET" action="{{ route('organisasi.show', $skpd->slug) }}">
              {{-- Pertahankan filter tags dan years jika ada saat melakukan search text --}}
              @foreach (request('tags', []) as $tagId)
                <input type="hidden" name="tags[]" value="{{ $tagId }}">
              @endforeach
              @foreach (request('years', []) as $year)
                <input type="hidden" name="years[]" value="{{ $year }}">
              @endforeach

              <svg class="absolute left-2.5 top-2.5 h-4 w-4 text-zinc-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <input type="search" name="query" value="{{ request('query') }}"
                placeholder="Cari dataset di organisasi ini..."
                class="w-full pl-9 pr-4 py-2 bg-white border border-zinc-200 rounded-md text-sm placeholder-zinc-400 focus:outline-none focus:ring-1 focus:ring-zinc-950 focus:border-zinc-950 shadow-sm">
              @if (request('query'))
                <a href="{{ route('organisasi.show', $skpd->slug) }}"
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
          @forelse ($datasets as $dataset)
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
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                      stroke="currentColor" class="h-4 w-4 text-zinc-400">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>

                    Diperbarui {{ $dataset->updated_at->diffForHumans() }}
                  </div>
                </div>
              </div>
            </div>
          @empty
            <div class="text-center py-12 border border-dashed border-zinc-200 rounded-lg">
              <p class="text-zinc-500 text-sm">Tidak ada dataset yang sesuai dengan kriteria pencarian.</p>
            </div>
          @endforelse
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
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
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
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M6.1584 3.13508C5.95694 3.32394 5.94673 3.64036 6.1356 3.84182L9.565 7.49985L6.1356 11.1579C5.94673 11.3593 5.95694 11.6758 6.1584 11.8646C6.35985 12.0535 6.67627 12.0433 6.86513 11.8418L10.6151 7.84182C10.7954 7.6495 10.7954 7.3502 10.6151 7.15788L6.86513 3.15788C6.67627 2.95642 6.35985 2.94622 6.1584 3.13508Z"
                    fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                </svg>
              </a>
            @else
              <span
                class="inline-flex items-center justify-center rounded-md text-sm font-medium h-9 w-9 border border-zinc-200 opacity-50 cursor-not-allowed">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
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
        <form action="{{ route('organisasi.show', $skpd->slug) }}" method="GET" class="sticky top-24 space-y-6">

          {{-- Pertahankan kata kunci pencarian jika ada --}}
          @if (request('query'))
            <input type="hidden" name="query" value="{{ request('query') }}">
          @endif

          <div>
            <h4 class="text-sm font-semibold text-zinc-950 mb-3">Topik</h4>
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
            <h4 class="text-sm font-semibold text-zinc-950 mb-3">Tahun Rilis</h4>
            <div class="grid grid-cols-2 gap-2">
              @foreach ($years as $year)
                <label
                  class="flex items-center justify-center py-1.5 px-3 border border-zinc-200 rounded-md cursor-pointer hover:bg-zinc-100 transition-colors has-[:checked]:border-zinc-950 has-[:checked]:bg-zinc-950 has-[:checked]:text-zinc-50 text-sm font-medium text-zinc-600 shadow-sm">
                  <input type="checkbox" name="years[]" value="{{ $year }}" class="sr-only"
                    @checked(in_array($year, request('years', [])))>
                  <span>{{ $year }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="pt-2">
            <button type="submit"
              class="inline-flex w-full items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-zinc-50 shadow transition-colors hover:bg-zinc-900/90 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950">
              Terapkan Filter
            </button>
            <a href="{{ route('organisasi.show', $skpd->slug) }}"
              class="inline-flex w-full mt-2 items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium shadow-sm transition-colors hover:bg-zinc-100 hover:text-zinc-900 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950 text-center text-zinc-900">
              Reset Filter
            </a>
          </div>

        </form>
      </aside>

    </div>
  </section>
@endsection
