<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Skpd;
use App\Models\Tag;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{

    public function index()
    {
        // Ambil SKPD, hitung datasetnya, dan ambil 3 dataset terbaru untuk masing-masing SKPD
        $skpdList = Skpd::withCount('datasets')
            ->with(['datasets' => function ($query) {
                $query->latest()->take(5)->with('tags');
            }])
            ->take(3)
            ->get();

        // Hitung distribusi tag per SKPD yang ditampilkan (1 query agregasi)
        $tagStats = Tag::select('tags.id', 'tags.name', 'datasets.skpd_id')
            ->join('dataset_tag', 'tags.id', '=', 'dataset_tag.tag_id')
            ->join('datasets', 'dataset_tag.dataset_id', '=', 'datasets.id')
            ->whereIn('datasets.skpd_id', $skpdList->pluck('id'))
            ->selectRaw('COUNT(datasets.id) as total')
            ->groupBy('datasets.skpd_id', 'tags.id', 'tags.name')
            ->orderByDesc('total')
            ->get()
            ->groupBy('skpd_id');

        // Format data chart dengan key sesuai ID tab ('skpd-{id}')
        $chartDataBySkpd = $skpdList->mapWithKeys(function ($skpd) use ($tagStats) {
            $items = $tagStats->get($skpd->id, collect());

            return [
                'skpd-' . $skpd->id => [
                    'labels' => $items->pluck('name')->values(),
                    'counts' => $items->pluck('total')->map(fn($val) => (int) $val)->values(),
                    'total_datasets' => (int) $skpd->datasets_count,
                ],
            ];
        });

        // Dataset global (jika masih digunakan di bagian lain)
        $datasets = Dataset::with('skpd')->latest()->take(3)->get();

        // count all datasets for the welcome page
        $totalDatasets = Dataset::count();
        // get 'newest' count of datasets added in the last 7 days
        $newestDatasetsCount = Dataset::where('updated_at', '>=', now()->subDays(7))->count();

        return view('welcome', compact(
            'skpdList',
            'chartDataBySkpd',
            'datasets',
            'totalDatasets',
            'newestDatasetsCount'
        ));
    }
}
