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
        <a href="{{ route('datasets.index') }}"
          class="inline-flex justify-center items-center px-6 py-3.5 border border-gray-300 shadow-sm text-sm font-semibold rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
          Jelajahi Dataset
        </a>
        <a href="{{ route('dokumentasiapi') }}"
          class="inline-flex justify-center items-center px-6 py-3.5 border border-transparent text-sm font-semibold rounded-lg text-white bg-[#111111] hover:bg-black transition-colors shadow-md">
          Dokumentasi API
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
        <div class="w-8 h-8 rounded border border-gray-200 flex items-center justify-center text-xs text-gray-400">0%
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
        <h3 class="text-2xl font-bold text-gray-900">{{ $totalDatasets }}</h3>
        <p class="text-xs text-green-500 font-medium mt-1 flex items-center gap-1">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
          </svg>
          {{ $newestDatasetsCount }} data baru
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
          <button onclick="changeTab(this, 'skpd-{{ $skpd->id }}')"
            class="tab-btn px-5 py-2 text-sm rounded-md transition-all whitespace-nowrap 
            {{ $index === 0 ? 'active font-semibold bg-white border border-blue-600 shadow-sm text-gray-900' : 'font-medium text-gray-600 border border-transparent hover:text-gray-900 hover:bg-gray-200' }}">
            {{ $skpd->alias ?? $skpd->name }}
          </button>
        @endforeach
      </div>
    </div>

    <div class="border-[3px] border-gray-100 rounded-2xl p-4 sm:p-6 lg:p-8 bg-white shadow-sm">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-start">

        {{-- Panel Kiri: Daftar Dataset per Instansi --}}
        <div
          class="border border-gray-200 rounded-xl p-4 md:p-6 flex flex-col justify-between gap-4 bg-white divide-y-2 divide-dashed divide-gray-200">
          @foreach ($skpdList as $index => $skpd)
            <div id="skpd-{{ $skpd->id }}" class="dataset-list-container divide-y-2 divide-dashed divide-gray-200"
              style="{{ $index === 0 ? '' : 'display: none;' }}">

              @forelse ($skpd->datasets as $dataset)
                <div class="py-4 first:pt-0 last:pb-0 space-y-1">
                  <a href="{{ route('datasets.show', ['orgs' => $skpd->slug, 'slug' => $dataset->slug]) }}"
                    class="text-base font-medium text-gray-900 hover:text-orange-600 line-clamp-2">{{ $dataset->title }}</a>
                  <p class="text-xs text-gray-500">{{ $dataset->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                  <div class="flex items-center justify-between mt-2">
                    <span
                      class="inline-block px-1.5 py-0.5 text-[10px] font-medium bg-slate-100 text-slate-600 rounded-sm capitalize">
                      {{ $dataset->tags->first()->name ?? 'Umum' }}
                    </span>
                    <a href="{{ route('datasets.show', ['orgs' => $skpd->slug, 'slug' => $dataset->slug]) }}"
                      class="flex items-center gap-1 text-orange-600 hover:text-orange-700 hover:border-b text-xs font-medium">
                      <span>Lihat Detail</span>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-3 h-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                      </svg>
                    </a>
                  </div>
                </div>
              @empty
                <div class="py-8 text-center text-sm text-gray-500">
                  Belum ada dataset yang diunggah oleh instansi ini.
                </div>
              @endforelse

            </div>
          @endforeach
        </div>

        {{-- Panel Kanan: Grafik Distribusi Dataset (Horizontal Bar Chart) --}}
        <div class="border border-gray-200 rounded-xl p-6 md:p-8 bg-white">
          <div class="text-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">Grafik Distribusi Dataset</h3>
            <p id="chartSubtitle" class="text-xs text-gray-500 mt-1">
              Total {{ $skpdList->first()?->datasets_count ?? 0 }} dataset terpublikasi
            </p>
          </div>

          <div id="chartWrapper" class="relative w-full" style="height: 260px;">
            <canvas id="datasetDistributionChart"></canvas>
          </div>

          <div id="chartEmptyState" class="hidden py-16 text-center text-sm text-gray-500">
            Belum ada distribusi kategori tag untuk instansi ini.
          </div>

          <p class="text-[11px] text-gray-400 mt-4 text-center">
            *Satu dataset dapat memiliki lebih dari satu kategori tag.
          </p>
        </div>

      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const chartDataBySkpd = @json($chartDataBySkpd);
    const initialSkpdKey = @json($skpdList->isNotEmpty() ? 'skpd-' . $skpdList->first()->id : null);
    let distributionChart = null;
    let activeTotalDatasets = 0;

    function renderOrUpdateChart(skpdKey) {
      const payload = chartDataBySkpd[skpdKey] || { labels: [], counts: [], total_datasets: 0 };
      const wrapper = document.getElementById('chartWrapper');
      const emptyState = document.getElementById('chartEmptyState');
      const subtitle = document.getElementById('chartSubtitle');

      activeTotalDatasets = payload.total_datasets;
      subtitle.textContent = `Total ${payload.total_datasets} dataset terpublikasi`;

      if (!payload.labels || payload.labels.length === 0) {
        wrapper.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
      }

      wrapper.classList.remove('hidden');
      emptyState.classList.add('hidden');

      // Tinggi grafik menyesuaikan jumlah tag agar label kategori tidak bertumpuk
      const dynamicHeight = Math.max(240, payload.labels.length * 42);
      wrapper.style.height = `${dynamicHeight}px`;

      if (distributionChart) {
        distributionChart.data.labels = payload.labels;
        distributionChart.data.datasets[0].data = payload.counts;
        distributionChart.resize();
        distributionChart.update();
        return;
      }

      const ctx = document.getElementById('datasetDistributionChart').getContext('2d');
      distributionChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: payload.labels,
          datasets: [{
            label: 'Jumlah Dataset',
            data: payload.counts,
            backgroundColor: '#2563eb',
            hoverBackgroundColor: '#1d4ed8',
            borderRadius: 6,
            borderSkipped: false,
            barThickness: 20,
          }]
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#111827',
              padding: 10,
              cornerRadius: 8,
              displayColors: false,
              callbacks: {
                label: function (context) {
                  const count = context.raw;
                  const pct = activeTotalDatasets > 0
                    ? ((count / activeTotalDatasets) * 100).toFixed(1)
                    : 0;
                  return `${count} Dataset (${pct}% dari total dataset SKPD)`;
                }
              }
            }
          },
          scales: {
            x: {
              beginAtZero: true,
              ticks: {
                precision: 0,
                color: '#6b7280',
                font: { size: 11 }
              },
              grid: {
                color: '#f3f4f6',
                drawBorder: false
              }
            },
            y: {
              ticks: {
                color: '#374151',
                font: { size: 12, weight: '500' }
              },
              grid: { display: false }
            }
          }
        }
      });
    }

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
        list.style.display = 'none';
      });
      document.getElementById(targetId).style.display = 'block';

      // 3. Perbarui Grafik Distribusi sesuai SKPD aktif
      renderOrUpdateChart(targetId);
    }

    document.addEventListener('DOMContentLoaded', function () {
      if (initialSkpdKey) {
        renderOrUpdateChart(initialSkpdKey);
      }
    });
  </script>
@endsection