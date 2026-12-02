<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Skpd;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatasetController extends Controller
{
    // global variables for paginate
    protected $perPage = 10;
    public function index()
    {
        $datasets = Dataset::with('skpd')->latest('updated_at')->paginate($this->perPage);
        $years = Dataset::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'asc')
            ->pluck('year');
        $skpdList = Skpd::withCount('datasets')->get();
        $tags = Tag::withCount('datasets')->get();

        return view('datasets', compact('datasets', 'years', 'skpdList', 'tags'));
    }

    // Search by word in title or description
    public function search($query = null)
    {
        $query = $query ?: request('query');
        $datasets = Dataset::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->with('skpd')
            ->latest()
            ->paginate($this->perPage);
        $years = Dataset::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'asc')
            ->pluck('year');
        $skpdList = Skpd::withCount('datasets')->get();
        $tags = Tag::withCount('datasets')->get();

        return view('datasets', compact('datasets', 'years', 'skpdList', 'tags'));
    }

    // Search by filter
    public function filter(Request $request)
    {
        // Memulai query builder Dataset
        $query = Dataset::query()->with(['skpd', 'tags']);

        // 1. Filter Pencarian Teks (Query)
        if ($request->filled('query')) {
            // [PERBAIKAN] Ganti query() dengan input()
            $searchTerm = $request->input('query');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // 2. Filter OPD (SKPD)
        // [PERBAIKAN] Ganti query() dengan input()
        $skpdFilters = $request->input('skpd', []);
        if (!empty($skpdFilters) && is_array($skpdFilters)) {
            $query->whereIn('skpd_id', $skpdFilters);
        }

        // 3. Filter Topik (Tag)
        // [PERBAIKAN] Ganti query() dengan input()
        $tagFilters = $request->input('tags', []);
        if (!empty($tagFilters) && is_array($tagFilters)) {
            $query->whereHas('tags', function ($q) use ($tagFilters) {
                $q->whereIn('tags.id', $tagFilters);
            });
        }

        // 4. Filter Tahun Rilis
        // [PERBAIKAN] Ganti query() dengan input()
        $yearFilters = $request->input('years', []);
        if (!empty($yearFilters) && is_array($yearFilters)) {
            $query->whereIn(DB::raw('YEAR(created_at)'), $yearFilters);
        }

        // Eksekusi data dengan pagination
        $datasets = $query->latest()->paginate($this->perPage)->withQueryString();

        // Mengambil data untuk Sidebar Aside
        $skpdList = Skpd::withCount('datasets')->get();
        $tags = Tag::withCount('datasets')->get();

        // Mengambil list tahun yang tersedia secara dinamis
        $years = Dataset::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('datasets', compact('datasets', 'skpdList', 'tags', 'years'));
    }

    // function show for detail dataset
    public function show(string $skpd_slug, string $dataset_slug)
    {
        // 1. Cari SKPD berdasarkan slug-nya
        $skpd = Skpd::where('slug', $skpd_slug)->firstOrFail();

        // 2. Cari dataset yang memiliki slug tersebut DAN dimiliki oleh skpd_id di atas
        $dataset = Dataset::where('slug', $dataset_slug)
            ->where('skpd_id', $skpd->id)
            ->with(['skpd', 'tags']) // Eager load relasi
            ->firstOrFail();
        // 3. Ambil metadata tambahan jika diperlukan (opsional, misal list tahun untuk kebutuhan lain)
        $years = Dataset::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'asc')
            ->pluck('year');
        return view('dataset-detail', compact('dataset', 'skpd', 'years'));
    }
}
