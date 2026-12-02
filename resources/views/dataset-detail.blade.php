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

      <div x-data="{ activePreview: 0 }" class="lg:col-span-2 space-y-10">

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
          <div class="rounded-lg border border-zinc-200 overflow-hidden shadow-sm">
            <ul class="divide-y divide-zinc-200">
              @forelse ($dataset->sources ?? [] as $index => $source)
                <li
                  class="flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-zinc-50 transition-colors gap-4">

                  <div class="flex items-start gap-4">
                    <x-dataset.filetype :type="$source['format'] ?? 'FILE'" />
                    <div>
                      <h3 class="text-sm font-semibold text-zinc-950 line-clamp-2">{{ $source['title'] ?? 'Tanpa Judul' }}
                      </h3>
                      <p class="text-xs text-zinc-500 mt-1">
                        Terakhir diperbarui:
                        {{ \Carbon\Carbon::parse($source['modify_at'] ?? now())->translatedFormat('d M Y') }}
                        •
                        @if (strtolower($source['format'] ?? '') === 'json')
                          REST API
                        @else
                          {{ number_format(($source['size'] ?? 0) / 1024, 2) }} KB
                        @endif
                      </p>
                    </div>
                  </div>

                  <div class="flex items-center gap-2 shrink-0">
                    @if (strtolower($source['format'] ?? '') === 'json')
                      @php
                        $filename = basename($source['document_path']);
                        $apiUrl = url("api/dataset/{$dataset->skpd->slug}/{$dataset->slug}/sources/{$filename}");
                      @endphp
                      {{-- Aksi Copy API Endpoint --}}
                      <button type="button" x-data="{
                          copied: false,
                          copyToClipboard(text) {
                              // 1. Coba gunakan Clipboard API modern jika tersedia (HTTPS / Localhost)
                              if (navigator.clipboard && window.isSecureContext) {
                                  navigator.clipboard.writeText(text)
                                      .then(() => this.showSuccess())
                                      .catch(err => console.error('Gagal menyalin:', err));
                              }
                              // 2. Fallback untuk HTTP lokal / IP Network
                              else {
                                  let textArea = document.createElement('textarea');
                                  textArea.value = text;
                                  // Hindari lompatan layar saat elemen difokuskan
                                  textArea.style.position = 'fixed';
                                  textArea.style.top = '0';
                                  textArea.style.left = '0';
                                  textArea.style.opacity = '0';
                      
                                  document.body.appendChild(textArea);
                                  textArea.focus();
                                  textArea.select();
                      
                                  try {
                                      let successful = document.execCommand('copy');
                                      if (successful) this.showSuccess();
                                  } catch (err) {
                                      console.error('Fallback gagal menyalin:', err);
                                      alert('Gagal menyalin teks pada browser ini.');
                                  }
                      
                                  document.body.removeChild(textArea);
                              }
                          },
                          showSuccess() {
                              this.copied = true;
                              setTimeout(() => this.copied = false, 2000);
                          }
                      }"
                        @click.prevent="copyToClipboard('{{ $apiUrl }}')"
                        class="text-xs font-medium text-zinc-600 border border-zinc-200 bg-white hover:bg-zinc-100 px-3 py-1.5 rounded-md transition-colors flex items-center gap-1.5"
                        :class="copied ? '!border-green-500 !text-green-700 !bg-green-50' : ''">
                        <span x-show="!copied"><x-icons.copy class="w-3.5 h-3.5" /></span>

                        <svg x-show="copied" x-cloak class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24"
                          stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>

                        <span x-text="copied ? 'Tersalin!' : 'Salin URL'"></span>
                      </button>
                    @else
                      {{-- Tombol Pratinjau --}}
                      <button x-show="activePreview !== {{ $index }}"
                        @click="activePreview = {{ $index }} ; document.getElementById('preview-section').scrollIntoView({ behavior: 'smooth' })"
                        class="text-xs font-medium text-zinc-600 border border-zinc-200 bg-white hover:bg-zinc-100 px-3 py-1.5 rounded-md transition-colors">
                        Pratinjau
                      </button>
                    @endif

                    {{-- Tombol Sedang Dilihat --}}
                    <button x-show="activePreview === {{ $index }}" x-cloak
                      class="text-xs font-medium text-zinc-900 bg-zinc-200 cursor-default px-3 py-1.5 rounded-md transition-colors">
                      Sedang Dilihat
                    </button>


                    <a href="{{ Storage::url($source['document_path'] ?? '') }}" target="_blank" download
                      class="text-xs font-medium text-white bg-zinc-900 hover:bg-zinc-800 px-3 py-1.5 rounded-md shadow-sm transition-colors">Unduh</a>
                  </div>
                </li>
              @empty
                <div class="p-4 border border-dashed border-zinc-200 rounded-lg text-center text-sm text-zinc-500">
                  Belum ada resource data yang diunggah.
                </div>
              @endforelse
            </ul>
          </div>
        </section>

        @if (count($dataset->sources ?? []) > 0)
          <section id="preview-section" class="scroll-mt-6">
            <div class="flex items-center md:items-end flex-col md:flex-row md:justify-between mb-4">
              <h2 class="text-xl font-semibold text-zinc-950 text-nowrap">Pratinjau Data</h2>

              {{-- Judul Dinamis Mengikuti File yang Dipilih --}}
              <span class="text-xs flex text-zinc-500 max-w-xs">
                Menampilkan:
                @foreach ($dataset->sources ?? [] as $index => $source)
                  <span x-show="activePreview === {{ $index }}" x-cloak
                    class="font-medium text-zinc-700 line-clamp-1">
                    &nbsp;{{ $source['title'] ?? 'Tanpa Judul' }} ({{ strtoupper($source['format'] ?? '') }})
                  </span>
                @endforeach
              </span>
            </div>

            <div
              class="w-full h-[600px] rounded-lg border border-zinc-200 bg-zinc-100 shadow-inner overflow-hidden relative flex items-center justify-center">

              {{-- Animasi Loading (Akan tertutup otomatis oleh bg-white iframe setelah iframe selesai dimuat) --}}
              <div class="absolute inset-0 flex flex-col items-center justify-center text-zinc-400 z-0">
                <svg class="w-12 h-12 mb-3 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
                <span class="text-sm font-medium">Memuat pratinjau dokumen...</span>
              </div>

              {{-- Looping Iframe berdasarkan data --}}
              @foreach ($dataset->sources ?? [] as $index => $source)
                @php
                  $format = strtolower($source['format'] ?? '');
                  $isOffice = in_array($format, ['xls', 'xlsx', 'doc', 'docx', 'ppt', 'pptx', 'csv']);
                @endphp

                <template x-if="activePreview === {{ $index }}">
                  @if ($isOffice)
                    <iframe class="relative z-10 w-full h-full bg-white"
                      src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode(asset('uploads/' . $source['document_path'])) }}"
                      frameborder="0" title="Office Preview">
                    </iframe>
                  @else
                    <iframe class="relative z-10 w-full h-full bg-white"
                      src="{{ Storage::url($source['document_path']) }}" frameborder="0" title="PDF/JSON Preview">
                    </iframe>
                  @endif
                </template>
              @endforeach

            </div>
            <p class="text-xs text-zinc-500 mt-2 text-center">
              Gunakan pratinjau ini untuk melihat sekilas isi data. Untuk analisis penuh, silakan unduh file.
            </p>
          </section>
        @endif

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
              <p class="text-xs font-semibold text-zinc-500 mb-1">Dipublikasikan</p>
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
