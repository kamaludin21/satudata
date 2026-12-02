@extends('layouts.app')

@section('content')
  <main class="mx-auto max-w-4xl space-y-10 px-6 py-12">
    <section class="space-y-4 rounded-2xl border border-gray-100 bg-white p-8 shadow-sm md:p-10">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white shadow-sm border border-gray-100 mb-8">
        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
          </path>
        </svg>
        <span class="text-xs font-semibold text-gray-700">Bagian dari Ekosistem Digital Indonesia</span>
      </div>
      <h1 class="text-3xl font-extrabold tracking-tight text-gray-950 md:text-4xl">Dokumentasi API Satu Data</h1>
      <p class="text-base leading-relaxed text-gray-600 md:text-lg">Selamat datang di dokumentasi API resmi Satu Data
        Kabupaten Karimun. Endpoint di bawah ini disediakan untuk mengakses data statistik sektoral secara transparan,
        terpadu, dan akurat untuk kebutuhan pengembangan aplikasi maupun analisis data.</p>
    </section>

    <section class="space-y-6 rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
        <div class="flex items-center gap-3">
          <span
            class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 uppercase">GET</span>
          <h2 class="text-xl font-bold tracking-tight text-gray-950">Daftar Dataset</h2>
        </div>
        <span class="font-mono text-xs text-gray-400">datasets.index</span>
      </div>

      <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 font-mono text-sm text-gray-800">/api/dataset</div>

      <p class="text-sm text-gray-600">Mengambil seluruh daftar dataset terbuka yang dipublikasikan oleh berbagai
        Organisasi Perangkat Daerah (OPD).</p>

      <div class="space-y-3">
        <h3 class="text-sm font-semibold text-gray-900">Query Parameters</h3>
        <div class="overflow-x-auto rounded-lg border border-gray-100">
          <table class="w-full text-left text-xs md:text-sm">
            <thead class="border-b border-gray-100 bg-gray-50 font-medium text-gray-500">
              <tr>
                <th class="px-4 py-3">Parameter</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Deskripsi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-gray-700">
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">page</td>
                <td class="px-4 py-3 font-mono text-gray-500">integer</td>
                <td class="px-4 py-3"><span class="text-gray-400">Opsional</span></td>
                <td class="px-4 py-3">Nomor halaman data (default: 1)</td>
              </tr>
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">limit</td>
                <td class="px-4 py-3 font-mono text-gray-500">integer</td>
                <td class="px-4 py-3"><span class="text-gray-400">Opsional</span></td>
                <td class="px-4 py-3">Jumlah data per halaman (default: 10)</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="space-y-6 rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
        <div class="flex items-center gap-3">
          <span
            class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 uppercase">GET</span>
          <h2 class="text-xl font-bold tracking-tight text-gray-950">Detail Dataset</h2>
        </div>
        <span class="font-mono text-xs text-gray-400">datasets.show</span>
      </div>

      <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 font-mono text-sm text-gray-800">/api/dataset/<span
          class="font-semibold text-orange-600">{orgs}</span>/<span class="font-semibold text-orange-600">{slug}</span>
      </div>

      <p class="text-sm text-gray-600">Mendapatkan informasi detail serta metadata lengkap dari satu dataset tertentu
        berdasarkan kode organisasi dan slug dataset.</p>

      <div class="space-y-3">
        <h3 class="text-sm font-semibold text-gray-900">URL Parameters</h3>
        <div class="overflow-x-auto rounded-lg border border-gray-100">
          <table class="w-full text-left text-xs md:text-sm">
            <thead class="border-b border-gray-100 bg-gray-50 font-medium text-gray-500">
              <tr>
                <th class="px-4 py-3">Parameter</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Deskripsi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-gray-700">
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">{orgs}</td>
                <td class="px-4 py-3 font-mono text-gray-500">string</td>
                <td class="px-4 py-3"><span class="font-medium text-red-500">Wajib</span></td>
                <td class="px-4 py-3">Slug identifikasi instansi/OPD pemilik data.</td>
              </tr>
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">{slug}</td>
                <td class="px-4 py-3 font-mono text-gray-500">string</td>
                <td class="px-4 py-3"><span class="font-medium text-red-500">Wajib</span></td>
                <td class="px-4 py-3">Slug unik dari nama dataset terkait.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="space-y-6 rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
        <div class="flex items-center gap-3">
          <span
            class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 uppercase">GET</span>
          <h2 class="text-xl font-bold tracking-tight text-gray-950">Detail JSON Source</h2>
        </div>
        <span class="font-mono text-xs text-gray-400">datasets.showJsonSource</span>
      </div>

      <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 font-mono text-sm break-all text-gray-800">
        /api/dataset/<span class="font-semibold text-orange-600">{orgs}</span>/<span
          class="font-semibold text-orange-600">{slug}</span>/sources/<span
          class="font-semibold text-orange-600">{filename}</span></div>

      <p class="text-sm text-gray-600">Mengunduh atau membaca langsung konten mentah (*raw data source*) dari file JSON
        pendukung dataset terkait.</p>

      <div class="space-y-3">
        <h3 class="text-sm font-semibold text-gray-900">URL Parameters</h3>
        <div class="overflow-x-auto rounded-lg border border-gray-100">
          <table class="w-full text-left text-xs md:text-sm">
            <thead class="border-b border-gray-100 bg-gray-50 font-medium text-gray-500">
              <tr>
                <th class="px-4 py-3">Parameter</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Deskripsi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-gray-700">
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">{orgs}</td>
                <td class="px-4 py-3 font-mono text-gray-500">string</td>
                <td class="px-4 py-3"><span class="font-medium text-red-500">Wajib</span></td>
                <td class="px-4 py-3">Slug identifikasi instansi/OPD.</td>
              </tr>
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">{slug}</td>
                <td class="px-4 py-3 font-mono text-gray-500">string</td>
                <td class="px-4 py-3"><span class="font-medium text-red-500">Wajib</span></td>
                <td class="px-4 py-3">Slug unik dari nama dataset.</td>
              </tr>
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">{filename}</td>
                <td class="px-4 py-3 font-mono text-gray-500">string</td>
                <td class="px-4 py-3"><span class="font-medium text-red-500">Wajib</span></td>
                <td class="px-4 py-3">Nama file JSON lengkap dengan ekstensinya.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="space-y-3"
        x-data='{ copied: false, code: &apos;{\n  "status": "success",\n  "data": [\n    {\n      "id": 1,\n      "tahun": "2026",\n      "jumlah_pns": 1420\n    }\n  ]\n}&apos; }'>
        <div class="flex items-center justify-between">
          <h3 class="text-sm font-semibold text-gray-900">Contoh Respon JSON (200 OK)</h3>
          <button @click="navigator.clipboard.writeText(code); copied = true; setTimeout(() => copied = false, 2000)"
            class="flex items-center gap-1 rounded bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-500 transition hover:bg-orange-50 hover:text-orange-600">
            <span x-text="copied ? 'Tersalin!' : 'Salin Kode'"></span>
          </button>
        </div>
        <div class="overflow-x-auto rounded-xl bg-gray-900 p-4 shadow-inner">
          <pre class="font-mono text-xs leading-relaxed text-gray-300" x-text="code"></pre>
        </div>
      </div>
    </section>

    <section class="space-y-6 rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
        <div class="flex items-center gap-3">
          <span
            class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 uppercase">GET</span>
          <h2 class="text-xl font-bold tracking-tight text-gray-950">Daftar Organisasi</h2>
        </div>
        <span class="font-mono text-xs text-gray-400">organisasi.index</span>
      </div>

      <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 font-mono text-sm text-gray-800">/api/organisasi</div>

      <p class="text-sm text-gray-600">Mengambil seluruh daftar organisasi (OPD) yang tersedia.</p>

      <div class="space-y-3">
        <h3 class="text-sm font-semibold text-gray-900">Query Parameters</h3>
        <div class="overflow-x-auto rounded-lg border border-gray-100">
          <table class="w-full text-left text-xs md:text-sm">
            <thead class="border-b border-gray-100 bg-gray-50 font-medium text-gray-500">
              <tr>
                <th class="px-4 py-3">Parameter</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Deskripsi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-gray-700">
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">page</td>
                <td class="px-4 py-3 font-mono text-gray-500">integer</td>
                <td class="px-4 py-3"><span class="text-gray-400">Opsional</span></td>
                <td class="px-4 py-3">Nomor halaman data (default: 1)</td>
              </tr>
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">limit</td>
                <td class="px-4 py-3 font-mono text-gray-500">integer</td>
                <td class="px-4 py-3"><span class="text-gray-400">Opsional</span></td>
                <td class="px-4 py-3">Jumlah data per halaman (default: 10)</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="space-y-6 rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
        <div class="flex items-center gap-3">
          <span
            class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 uppercase">GET</span>
          <h2 class="text-xl font-bold tracking-tight text-gray-950">Daftar Dataset Organisasi</h2>
        </div>
        <span class="font-mono text-xs text-gray-400">organisasi.show</span>
      </div>

      <div class="rounded-lg border border-gray-100 bg-gray-50 p-3 font-mono text-sm text-gray-800">/api/organisasi/{slug}</div>

      <p class="text-sm text-gray-600">Mengambil seluruh daftar dataset terbuka yang dipublikasikan oleh berbagai
        Organisasi Perangkat Daerah (OPD).</p>

      <div class="space-y-3">
        <h3 class="text-sm font-semibold text-gray-900">Query Parameters</h3>
        <div class="overflow-x-auto rounded-lg border border-gray-100">
          <table class="w-full text-left text-xs md:text-sm">
            <thead class="border-b border-gray-100 bg-gray-50 font-medium text-gray-500">
              <tr>
                <th class="px-4 py-3">Parameter</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Deskripsi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-gray-700">
              <tr>
                <td class="px-4 py-3 font-mono font-medium text-orange-600">{orgs}</td>
                <td class="px-4 py-3 font-mono text-gray-500">string</td>
                <td class="px-4 py-3"><span class="font-medium text-red-500">Wajib</span></td>
                <td class="px-4 py-3">Slug identifikasi instansi/OPD pemilik data.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
@endsection
