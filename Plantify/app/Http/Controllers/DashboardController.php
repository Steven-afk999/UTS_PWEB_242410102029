<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalTanaman = Plant::count();
        $totalKategori = Category::count();
        $totalStok = Plant::sum('stock');

        // Data chart: jumlah tanaman per kategori
        $kategori = Category::pluck('name');
        $jumlah = Category::withCount('plants')->pluck('plants_count');

        // Data chart: total stok per kategori
        $stokKategori = Category::withSum('plants', 'stock')->pluck('plants_sum_stock');

        return view('dashboard.index', compact(
            'totalTanaman',
            'totalKategori',
            'totalStok',
            'kategori',
            'jumlah',
            'stokKategori'
        ));
    }
}
