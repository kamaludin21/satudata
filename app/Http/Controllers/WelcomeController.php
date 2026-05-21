<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil SKPD, hitung datasetnya, dan ambil 3 dataset terbaru untuk masing-masing SKPD
        $skpdList = \App\Models\Skpd::withCount('datasets')
            ->with(['datasets' => function ($query) {
                $query->latest()->take(3)->with('tags'); // Pre-load tags untuk label kategori
            }])
            ->get();

        // Dataset global (jika masih digunakan di bagian lain)
        $datasets = \App\Models\Dataset::with('skpd')->latest()->take(3)->get();

        return view('welcome', compact('skpdList', 'datasets'));
    }
}
