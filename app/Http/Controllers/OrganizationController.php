<?php

namespace App\Http\Controllers;

use App\Models\Skpd;
use App\Models\Dataset;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    protected $perPage = 10;
    public function index()
    {
        $skpds = \App\Models\Skpd::paginate($this->perPage);
        return view('organisasi', compact('skpds'));
    }

    public function show(string $slug, Request $request)
    {
        // 1. Ambil data SKPD berdasarkan slug
        $skpd = Skpd::where('slug', $slug)->firstOrFail();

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
        if (!empty($tagFilters) && is_array($tagFilters)) {
            $datasetQuery->whereHas('tags', function ($q) use ($tagFilters) {
                $q->whereIn('tags.id', $tagFilters);
            });
        }

        // C. Filter Tahun Rilis
        $yearFilters = $request->input('years', []);
        if (!empty($yearFilters) && is_array($yearFilters)) {
            $datasetQuery->whereIn(DB::raw('YEAR(created_at)'), $yearFilters);
        }

        // 3. Eksekusi pagination dataset (pertahankan query parameter di URL)
        $datasets = $datasetQuery->latest()->paginate($this->perPage)->withQueryString();

        // --- DATA UNTUK SIDEBAR ASIDE ---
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

        return view('organisasi-detail', compact('skpd', 'datasets', 'tags', 'years'));
    }
}
