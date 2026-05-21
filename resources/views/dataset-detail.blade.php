@extends('layouts.app')

@section('content')
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 bg-white min-h-screen font-sans text-zinc-950">

    <nav class="mb-6 flex text-sm text-zinc-500">
      <ol class="flex items-center space-x-2">
        <li><a href="/" class="hover:text-zinc-900 transition-colors">Beranda</a></li>
        <li><span class="mx-1">/</span></li>
        <li><a href="{{ route('organisasi.index') }}" class="hover:text-zinc-900 transition-colors">Organisasi</a></li>
        <li><span class="mx-1">/</span></li>
        <li>
          <a href="{{ route('organisasi.show', $skpd->slug) }}" class="hover:text-zinc-900 transition-colors">
            {{ $skpd->name }}
          </a>
        </li>
        <li><span class="mx-1">/</span></li>
        <li class="font-medium text-zinc-900" aria-current="page">
          {{ Str::limit($dataset->title, 30) }}
        </li>
      </ol>
    </nav>

    <div class="mb-10 pb-6 border-b border-zinc-200">
      <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
        <div class="flex-1 space-y-8">
          <div class="flex items-center gap-3">
            <span class="text-sm text-zinc-500 flex items-center">
              <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                </path>
              </svg>
              {{ $skpd->alias ?? $skpd->name }}
            </span>
          </div>

          <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-zinc-950 leading-tight">
            {{ $dataset->title }}
          </h1>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          {{-- TODO: Later --}}
          {{-- Aktifkan nanti --}}
          {{-- <button
            class="inline-flex h-10 items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium shadow-sm transition-colors hover:bg-zinc-100 hover:text-zinc-900">
            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
              </path>
            </svg>
            Bagikan
          </button> --}}
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

      <div class="lg:col-span-2 space-y-10">

        <section>
          <h2 class="text-xl font-semibold mb-4 text-zinc-950">Deskripsi Dataset</h2>
          <div class="prose prose-zinc max-w-none text-zinc-600 text-sm leading-relaxed space-y-4">
            <p>
              {{ $dataset->description }}
            </p>
          </div>
        </section>

        <section>
          <h2 class="text-xl font-semibold mb-4 text-zinc-950">Topik</h2>
          <div class="flex flex-wrap gap-2">
            @foreach ($dataset->tags as $tag)
              <span
                class="inline-flex items-center text-xs font-medium text-zinc-600 bg-zinc-50 border border-zinc-200 px-3 py-1 rounded-full">
                {{ $tag->name }}
              </span>
            @endforeach
          </div>
        </section>

        <section class="space-y-2">
          <h2 class="text-xl font-semibold mb-4 text-zinc-950">Data & Sumber</h2>

          {{-- Looping langsung ke field sources (atau resource sesuai nama database Anda) --}}
          @forelse ($dataset->sources ?? [] as $source)
            <div
              class="p-4 border border-zinc-200 rounded-lg bg-white hover:border-zinc-300 shadow-sm transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div class="flex items-start gap-3">
                <span
                    class="mt-1 inline-flex items-center justify-center rounded-md bg-zinc-900 px-2 py-1 text-[11px] font-bold text-zinc-50 shrink-0 uppercase">{{ $source['format'] ?? 'FILE' }}</span>
                

                <div>
                  <h3 class="text-sm font-semibold text-zinc-900">
                    {{ $source['title'] ?? 'Tanpa Judul' }}
                  </h3>
                  <p class="text-xs text-zinc-500 mt-0.5">
                    File: {{ basename($source['document_path']) }}
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto justify-end">
                {{-- Link Unduhan Otomatis --}}
                {{-- Asumsi file disimpan di folder storage/app/public, gunakan Storage::url() atau asset('storage/...') --}}
                <a href="{{ Storage::url($source['document_path']) }}" target="_blank" download
                  class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-3 py-2 text-xs font-medium text-zinc-50 hover:bg-zinc-900/90 shadow">
                  <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                  </svg>
                  Unduh
                </a>
              </div>
            </div>
          @empty
            <div class="p-4 border border-dashed border-zinc-200 rounded-lg text-center text-sm text-zinc-500">
              Belum ada resource data yang diunggah.
            </div>
          @endforelse


          {{-- Menampilkan file dari field $dataset->sources['<source_key>'] --}}
          {{-- <div class="rounded-lg border border-zinc-200 overflow-hidden shadow-sm">
            <ul class="divide-y divide-zinc-200">

              <li
                class="flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-zinc-50 transition-colors gap-4">
                <div class="flex items-start gap-4">
                  <span
                    class="mt-1 inline-flex items-center justify-center rounded-md bg-zinc-900 px-2 py-1 text-[11px] font-bold text-zinc-50 shrink-0">CSV</span>
                  <div>
                    <h3 class="text-sm font-semibold text-zinc-950">Data Agregat IPM Kab/Kota 2023</h3>
                    <p class="text-xs text-zinc-500 mt-1">Terakhir diperbarui: 15 Jan 2024 • 1.2 MB</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                  <button
                    class="text-xs font-medium text-zinc-600 border border-zinc-200 bg-white hover:bg-zinc-100 px-3 py-1.5 rounded-md transition-colors">Pratinjau</button>
                  <button
                    class="text-xs font-medium text-white bg-zinc-900 hover:bg-zinc-800 px-3 py-1.5 rounded-md shadow-sm transition-colors">Unduh</button>
                </div>
              </li>

              <li
                class="flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-zinc-50 transition-colors gap-4">
                <div class="flex items-start gap-4">
                  <span
                    class="mt-1 inline-flex items-center justify-center rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] font-bold text-zinc-900 shrink-0 shadow-sm">XLSX</span>
                  <div>
                    <h3 class="text-sm font-semibold text-zinc-950">Dataset Raw IPM & Dimensi (Excel)</h3>
                    <p class="text-xs text-zinc-500 mt-1">Terakhir diperbarui: 15 Jan 2024 • 3.4 MB</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                  <button
                    class="text-xs font-medium text-zinc-600 border border-zinc-200 bg-white hover:bg-zinc-100 px-3 py-1.5 rounded-md transition-colors">Pratinjau</button>
                  <button
                    class="text-xs font-medium text-white bg-zinc-900 hover:bg-zinc-800 px-3 py-1.5 rounded-md shadow-sm transition-colors">Unduh</button>
                </div>
              </li>

              <li
                class="flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-zinc-50 transition-colors gap-4">
                <div class="flex items-start gap-4">
                  <span
                    class="mt-1 inline-flex items-center justify-center rounded-md bg-blue-50 border border-blue-200 px-2 py-1 text-[11px] font-bold text-blue-700 shrink-0">JSON</span>
                  <div>
                    <h3 class="text-sm font-semibold text-zinc-950">API Endpoint IPM Kab/Kota (JSON)</h3>
                    <p class="text-xs text-zinc-500 mt-1">Terakhir diperbarui: Real-time • REST API</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                  <button
                    class="text-xs font-medium text-zinc-600 border border-zinc-200 bg-white hover:bg-zinc-100 px-3 py-1.5 rounded-md transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                      </path>
                    </svg>
                    Salin URL
                  </button>
                  <button
                    class="text-xs font-medium text-white bg-zinc-900 hover:bg-zinc-800 px-3 py-1.5 rounded-md shadow-sm transition-colors">Akses
                    API</button>
                </div>
              </li>

              <li
                class="flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-zinc-50 transition-colors gap-4">
                <div class="flex items-start gap-4">
                  <span
                    class="mt-1 inline-flex items-center justify-center rounded-md bg-orange-50 border border-orange-200 px-2 py-1 text-[11px] font-bold text-orange-700 shrink-0">XML</span>
                  <div>
                    <h3 class="text-sm font-semibold text-zinc-950">Struktur Data IPM Terbuka (XML)</h3>
                    <p class="text-xs text-zinc-500 mt-1">Terakhir diperbarui: 15 Jan 2024 • 2.8 MB</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                  <button
                    class="text-xs font-medium text-zinc-600 border border-zinc-200 bg-white hover:bg-zinc-100 px-3 py-1.5 rounded-md transition-colors">Pratinjau</button>
                  <button
                    class="text-xs font-medium text-white bg-zinc-900 hover:bg-zinc-800 px-3 py-1.5 rounded-md shadow-sm transition-colors">Unduh</button>
                </div>
              </li>

              <li
                class="flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-zinc-50 transition-colors gap-4">
                <div class="flex items-start gap-4">
                  <span
                    class="mt-1 inline-flex items-center justify-center rounded-md bg-red-50 border border-red-200 px-2 py-1 text-[11px] font-bold text-red-600 shrink-0">PDF</span>
                  <div>
                    <h3 class="text-sm font-semibold text-zinc-950">Buku Laporan Analisis IPM 2023</h3>
                    <p class="text-xs text-zinc-500 mt-1">Terakhir diperbarui: 20 Jan 2024 • 5.8 MB</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                  <button
                    class="text-xs font-medium text-zinc-900 bg-zinc-200 hover:bg-zinc-300 px-3 py-1.5 rounded-md transition-colors">Sedang
                    Dilihat</button>
                  <button
                    class="text-xs font-medium text-white bg-zinc-900 hover:bg-zinc-800 px-3 py-1.5 rounded-md shadow-sm transition-colors">Unduh</button>
                </div>
              </li>
            </ul>
          </div> --}}
        </section>

        <section id="preview-section">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-zinc-950">Pratinjau Data</h2>
            {{-- <span class="text-xs text-zinc-500">Menampilkan: Buku Laporan Analisis IPM 2023 (PDF)</span> --}}
          </div>

          <div
            class="w-full h-[600px] rounded-lg border border-zinc-200 bg-zinc-100 shadow-inner overflow-hidden relative flex items-center justify-center">

            <div class="absolute inset-0 flex flex-col items-center justify-center text-zinc-400 z-0">
              <svg class="w-12 h-12 mb-3 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
              </svg>
              <span class="text-sm font-medium">Memuat pratinjau dokumen...</span>
            </div>

            <iframe class="relative z-10 w-full h-full bg-white"
              src="https://view.officeapps.live.com/op/embed.aspx?src=https://file-examples.com/wp-content/storage/2017/02/file_example_XLSX_50.xlsx"
              frameborder="0" title="File Preview">
            </iframe>
          </div>
          <p class="text-xs text-zinc-500 mt-2 text-center">
            Gunakan pratinjau ini untuk melihat sekilas isi data. Untuk analisis penuh, silakan unduh file.
          </p>
          {{-- <pre>{{ json_encode($dataset->sources, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre> --}}
        </section>

      </div>

      <aside class="lg:col-span-1">
        <div class="rounded-lg border border-zinc-200 bg-white shadow-sm overflow-hidden sticky top-24">

          <div class="bg-zinc-50 border-b border-zinc-200 px-5 py-4">
            <h3 class="text-xs font-semibold text-zinc-950 uppercase tracking-wider">Metadata</h3>
          </div>

          <div class="p-5 space-y-4 text-sm">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Produsen Data</p>
              <a href="{{ route('organisasi.show', $skpd->slug) }}"
                class="flex items-center gap-2 text-blue-600 underline">
                {{ $skpd->name }}
              </a>
            </div>

            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Pemelihara Data</p>
              <a href="{{ route('organisasi.show', $skpd->slug) }}"
                class="flex items-center gap-2 text-blue-600 underline">
                {{ $skpd->name }}
              </a>
            </div>
            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Terakhir Diperbarui</p>
              <p class="text-zinc-900">{{ $dataset->updated_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Dibuat Pada</p>
              <p class="text-zinc-900">{{ $dataset->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Lisensi</p>
              <a href="https://opendatacommons.org/licenses/odbl/1-0/" target="_blank"
                class="font-medium text-blue-600 hover:underline flex items-center">
                Open Database License (ODbL)
                <svg class="ml-1 w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
              </a>
            </div>
            <hr class="border-zinc-100">

            @if (isset($dataset->metadata['contact_email']))
              <div>
                <p class="text-xs font-semibold text-zinc-500 mb-1">Kontak</p>
                <p class="text-zinc-900">{{ $dataset->metadata['contact_email'] }}</p>
              </div>
              <hr class="border-zinc-100">
            @endif
            @if (isset($dataset->metadata['frequency']))
              <div>
                <p class="text-xs font-semibold text-zinc-500 mb-1">Frekuensi Pembaruan</p>
                <p class="text-zinc-900 capitalize">{{ $dataset->metadata['frequency'] }}</p>
              </div>
              <hr class="border-zinc-100">
            @endif
            @if (isset($dataset->metadata['unit']))
              <div>
                <p class="text-xs font-semibold text-zinc-500 mb-1">Satuan Dataset</p>
                <p class="text-zinc-900">{{ $dataset->metadata['unit'] }}</p>
              </div>
              <hr class="border-zinc-100">
            @endif


          </div>
        </div>
      </aside>

    </div>
  </section>
@endsection
