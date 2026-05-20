@extends('layouts.app')

@section('content')
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 bg-white min-h-screen font-sans text-zinc-950">

    <nav class="mb-6 flex text-sm text-zinc-500">
      <ol class="flex items-center space-x-2">
        <li><a href="#" class="hover:text-zinc-900 transition-colors">Beranda</a></li>
        <li><span class="mx-1">/</span></li>
        <li><a href="#" class="hover:text-zinc-900 transition-colors">Organisasi</a></li>
        <li><span class="mx-1">/</span></li>
        <li><a href="#" class="hover:text-zinc-900 transition-colors">Badan Pusat Statistik</a></li>
        <li><span class="mx-1">/</span></li>
        <li class="font-medium text-zinc-900" aria-current="page">Indeks Pembangunan Manusia...</li>
      </ol>
    </nav>

    <div class="mb-10 pb-6 border-b border-zinc-200">
      <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
        <div class="flex-1 space-y-4">
          <div class="flex items-center gap-3">
            <span class="text-sm text-zinc-500 flex items-center">
              <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                </path>
              </svg>
              Badan Pusat Statistik
            </span>
          </div>

          <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-zinc-950 leading-tight">
            Indeks Pembangunan Manusia (IPM) Tingkat Kabupaten/Kota
          </h1>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <button
            class="inline-flex h-10 items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium shadow-sm transition-colors hover:bg-zinc-100 hover:text-zinc-900">
            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
              </path>
            </svg>
            Bagikan
          </button>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

      <div class="lg:col-span-2 space-y-10">

        <section>
          <h2 class="text-xl font-semibold mb-4 text-zinc-950">Deskripsi Dataset</h2>
          <div class="prose prose-zinc max-w-none text-zinc-600 text-sm leading-relaxed space-y-4">
            <p>
              Dataset ini berisi angka Indeks Pembangunan Manusia (IPM) di tingkat Kabupaten/Kota seluruh Indonesia. IPM
              menjelaskan bagaimana penduduk dapat mengakses hasil pembangunan dalam memperoleh pendapatan, kesehatan,
              pendidikan, dan sebagainya.
            </p>
            <p>
              IPM dibentuk oleh tiga dimensi dasar: Umur panjang dan hidup sehat (a long and healthy life), Pengetahuan
              (knowledge), dan Standar hidup layak (decent standard of living). Dataset ini sangat berguna untuk evaluasi
              kinerja pemerintah daerah maupun pusat.
            </p>
          </div>
        </section>

        <section>
          <h2 class="text-xl font-semibold mb-4 text-zinc-950">Topik</h2>
          <div class="flex flex-wrap gap-2">
            <span
              class="inline-flex items-center rounded-full border border-zinc-200 px-3 py-1 text-sm font-medium text-zinc-900">
              Pembangunan
            </span>
            <span
              class="inline-flex items-center rounded-full border border-zinc-200 px-3 py-1 text-sm font-medium text-zinc-900">
              Statistik
            </span>
            <span
              class="inline-flex items-center rounded-full border border-zinc-200 px-3 py-1 text-sm font-medium text-zinc-900">
              Kesejahteraan
            </span>
          </div>
        </section>

        <section>
          <h2 class="text-xl font-semibold mb-4 text-zinc-950">Data & Sumber</h2>
          <div class="rounded-lg border border-zinc-200 overflow-hidden shadow-sm">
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
          </div>
        </section>

        <section id="preview-section">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-zinc-950">Pratinjau Data</h2>
            <span class="text-xs text-zinc-500">Menampilkan: Buku Laporan Analisis IPM 2023 (PDF)</span>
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
        </section>

      </div>

      <aside class="lg:col-span-1">
        <div class="rounded-lg border border-zinc-200 bg-white shadow-sm overflow-hidden sticky top-24">

          <div class="bg-zinc-50 border-b border-zinc-200 px-5 py-4">
            <h3 class="text-xs font-semibold text-zinc-950 uppercase tracking-wider">Metadata</h3>
          </div>

          <div class="p-5 space-y-4 text-sm">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Organisasi</p>
              <p class="text-zinc-900 flex items-center gap-2">
                Badan Pusat Statistik
              </p>
            </div>

            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Terakhir Diperbarui</p>
              <p class="text-zinc-900">15 Januari 2024, 09:30 WIB</p>
            </div>

            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Dibuat Pada</p>
              <p class="text-zinc-900">10 Januari 2024, 14:00 WIB</p>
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

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Pemelihara Data (Maintainer)</p>
              <p class="text-zinc-900">Dinas Kominfo</p>
            </div>

            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Email Kontak</p>
              <a href="mailto:bpshq@bps.go.id" class="text-blue-600 hover:underline">bpshq@bps.go.id</a>
            </div>

            <hr class="border-zinc-100">

            <div>
              <p class="text-xs font-semibold text-zinc-500 mb-1">Frekuensi</p>
              <p class="text-zinc-900">Bulanan</a>
            </div>

          </div>
        </div>
      </aside>

    </div>
  </section>
@endsection
