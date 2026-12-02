<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\Skpd;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatasetController extends Controller
{
    // Global variable for paginate
    protected $perPage = 10;

    /**
     * Helper untuk mengambil data master / filter options (Sidebar)
     */
    private function getFilterData()
    {
        return [
            'years' => Dataset::selectRaw('YEAR(created_at) as year')
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year'),
            'skpdList' => Skpd::withCount('datasets')->get(),
            'tags' => Tag::withCount('datasets')->get(),
        ];
    }

    /**
     * Get All Datasets
     */
    public function index()
    {
        $datasets = Dataset::with(['skpd', 'tags'])
            ->latest('updated_at')
            ->paginate($this->perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar semua dataset berhasil diambil',
            'data' => $datasets,
            'meta' => $this->getFilterData()
        ], 200);
    }

    /**
     * Search by word in title or description
     */
    public function search($query = null)
    {
        $query = $query ?: request('query');

        $datasets = Dataset::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->with(['skpd', 'tags'])
            ->latest()
            ->paginate($this->perPage);

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian dataset',
            'data' => $datasets,
            'meta' => $this->getFilterData()
        ], 200);
    }

    /**
     * Search by complex filters
     */
    public function filter(Request $request)
    {
        $query = Dataset::query()->with(['skpd', 'tags']);

        // 1. Filter Pencarian Teks (Query)
        if ($request->filled('query')) {
            $searchTerm = $request->input('query');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // 2. Filter OPD (SKPD)
        $skpdFilters = $request->input('skpd', []);
        if (!empty($skpdFilters) && is_array($skpdFilters)) {
            $query->whereIn('skpd_id', $skpdFilters);
        }

        // 3. Filter Topik (Tag)
        $tagFilters = $request->input('tags', []);
        if (!empty($tagFilters) && is_array($tagFilters)) {
            $query->whereHas('tags', function ($q) use ($tagFilters) {
                $q->whereIn('tags.id', $tagFilters);
            });
        }

        // 4. Filter Tahun Rilis
        $yearFilters = $request->input('years', []);
        if (!empty($yearFilters) && is_array($yearFilters)) {
            $query->whereIn(DB::raw('YEAR(created_at)'), $yearFilters);
        }

        // Eksekusi data dengan pagination
        $datasets = $query->latest()->paginate($this->perPage)->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Hasil filter dataset',
            'data' => $datasets,
            'meta' => $this->getFilterData()
        ], 200);
    }

    /**
     * Show detail dataset
     */
    public function show(string $skpd_slug, string $dataset_slug)
    {
        // 1. Cari SKPD berdasarkan slug-nya (Gunakan first agar bisa melempar JSON 404)
        $skpd = Skpd::where('slug', $skpd_slug)->first();

        if (!$skpd) {
            return response()->json([
                'success' => false,
                'message' => 'SKPD tidak ditemukan'
            ], 404);
        }

        // 2. Cari dataset berdasarkan slug dan skpd_id
        $dataset = Dataset::where('slug', $dataset_slug)
            ->where('skpd_id', $skpd->id)
            ->with(['skpd', 'tags'])
            ->first();

        if (!$dataset) {
            return response()->json([
                'success' => false,
                'message' => 'Dataset tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail dataset berhasil diambil',
            'data' => $dataset,
        ], 200);
    }

    /**
     * Membaca dan mengembalikan isi file JSON sebagai API Endpoint
     */
    public function showJsonSource(string $skpd_slug, string $dataset_slug, string $filename)
    {
        // 1. Validasi SKPD dan Dataset
        $skpd = Skpd::where('slug', $skpd_slug)->first();
        if (!$skpd) {
            return response()->json(['success' => false, 'message' => 'SKPD tidak ditemukan'], 404);
        }

        $dataset = Dataset::where('slug', $dataset_slug)
            ->where('skpd_id', $skpd->id)
            ->first();

        if (!$dataset) {
            return response()->json(['success' => false, 'message' => 'Dataset tidak ditemukan'], 404);
        }

        // 2. Cari kecocokan nama file di dalam properti "sources"
        $sources = $dataset->sources ?? [];
        $matchedSource = null;

        foreach ($sources as $source) {
            if (strtolower($source['format'] ?? '') === 'json') {
                // basename() akan mengambil "01KSM...NG.json" dari "source/2026-05/json/01KSM...NG.json"
                $sourceFilename = basename($source['document_path']);

                if ($sourceFilename === $filename) {
                    $matchedSource = $source;
                    break;
                }
            }
        }

        // Jika tidak ada source dengan format json dan nama file yang cocok
        if (!$matchedSource) {
            return response()->json([
                'success' => false,
                'message' => 'File JSON tidak ditemukan pada dataset ini'
            ], 404);
        }

        // 3. Cek keberadaan file fisik di Storage
        $path = $matchedSource['document_path'];

        // Asumsi file disimpan di disk 'public' (sesuaikan jika Anda menggunakan disk lain seperti 'local' atau 's3')
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return response()->json([
                'success' => false,
                'message' => 'Data fisik file tidak ditemukan di server'
            ], 404);
        }

        // 4. Baca file dan konversi teks ke array PHP
        $content = \Illuminate\Support\Facades\Storage::disk('public')->get($path);
        $jsonContent = json_decode($content, true);

        // Validasi apakah file benar-benar JSON yang valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'success' => false,
                'message' => 'Isi file korup atau bukan format JSON yang valid'
            ], 500);
        }

        // 5. Kembalikan isi data JSON mentah
        // (Sengaja tidak dibungkus dengan "success" & "data" agar consumer/tools BI dapat langsung membaca struktur asli datanya)
        return response()->json($jsonContent, 200);
    }
}
