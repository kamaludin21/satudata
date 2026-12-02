<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Skpd;
use App\Models\Dataset;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    protected $perPage = 10;

    /**
     * Menampilkan daftar semua Organisasi (SKPD)
     */
    public function index(Request $request)
    {
        // Memungkinkan client untuk mengubah jumlah data per halaman
        $perPage = $request->input('per_page', $this->perPage);
        $skpds = Skpd::paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar Organisasi (SKPD) berhasil diambil',
            'data'    => $skpds
        ], 200);
    }

    /**
     * Menampilkan detail Organisasi beserta Dataset dan data Filter
     */
    public function show(string $slug, Request $request)
    {
        // 1. Ambil data SKPD berdasarkan slug
        $skpd = Skpd::where('slug', $slug)->first();

        // Kembalikan 404 JSON yang rapi jika tidak ditemukan
        if (!$skpd) {
            return response()->json([
                'success' => false,
                'message' => 'Organisasi (SKPD) tidak ditemukan',
            ], 404);
        }

        // 2. Mulai query dari relasi datasets milik SKPD ini saja
        $datasetQuery = $skpd->datasets()->with(['skpd', 'tags']);

        // --- LOGIKA FILTER & SEARCH ---

        // A. Pencarian Teks
        if ($request->filled('query')) {
            $searchTerm = $request->input('query');
            $datasetQuery->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // B. Filter Topik (Tags)
        $tagFilters = $request->input('tags', []);
        // Jika client mengirim string dipisahkan koma (misal: ?tags=1,2,3)
        if (is_string($tagFilters)) {
            $tagFilters = explode(',', $tagFilters);
        }

        if (!empty($tagFilters) && is_array($tagFilters)) {
            $datasetQuery->whereHas('tags', function ($q) use ($tagFilters) {
                $q->whereIn('tags.id', $tagFilters);
            });
        }

        // C. Filter Tahun Rilis
        $yearFilters = $request->input('years', []);
        // Jika client mengirim string dipisahkan koma (misal: ?years=2023,2024)
        if (is_string($yearFilters)) {
            $yearFilters = explode(',', $yearFilters);
        }

        if (!empty($yearFilters) && is_array($yearFilters)) {
            $datasetQuery->whereIn(DB::raw('YEAR(created_at)'), $yearFilters);
        }

        // 3. Eksekusi pagination dataset
        $perPage = $request->input('per_page', $this->perPage);
        $datasets = $datasetQuery->latest()->paginate($perPage)->withQueryString();

        // --- DATA METADATA (Untuk Filter di Frontend) ---
        // Mengambil list topik/tags yang hanya dimiliki oleh dataset milik SKPD ini
        $tags = Tag::whereHas('datasets', function ($q) use ($skpd) {
            $q->where('skpd_id', $skpd->id);
        })->withCount(['datasets' => function ($q) use ($skpd) {
            $q->where('skpd_id', $skpd->id);
        }])->get();

        // Mengambil list tahun yang tersedia secara dinamis dari dataset milik SKPD ini
        $years = Dataset::where('skpd_id', $skpd->id)
            ->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'asc')
            ->pluck('year');

        // 4. Return Data
        return response()->json([
            'success' => true,
            'message' => 'Detail Organisasi dan Dataset berhasil diambil',
            'data'    => [
                'organization' => $skpd,
                'datasets'     => $datasets,
                'meta_filters' => [
                    'available_tags'  => $tags,
                    'available_years' => $years
                ]
            ]
        ], 200);
    }
}
