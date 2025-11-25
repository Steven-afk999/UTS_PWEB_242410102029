<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PlantsExport;

class PlantController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $category_id = $request->category_id;

        // Query dasar + relasi kategori
        $plants = Plant::with('category');

        // Search berdasarkan nama tanaman
        if ($search) {
            $plants->where('name', 'ILIKE', '%' . $search . '%');
        }

        // Filter berdasarkan kategori
        if ($category_id) {
            $plants->where('category_id', $category_id);
        }

        // PAGINATION — tampilkan 10 data per halaman
        $data = $plants->paginate(10)->withQueryString();

        // Semua kategori untuk filter
        $categories = Category::all();

        return view('plants.index', compact('data', 'categories', 'search', 'category_id'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('plants.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'description' => 'nullable'
        ]);

        Plant::create($request->all());

        return redirect()->route('plants.index')->with('success', 'Tanaman berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $plant = Plant::findOrFail($id);
        $categories = Category::all();
        return view('plants.edit', compact('plant', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'description' => 'nullable'
        ]);

        $plant = Plant::findOrFail($id);

        $plant->update($request->all());

        return redirect()->route('plants.index')->with('success', 'Tanaman berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Plant::destroy($id);

        return redirect()->route('plants.index')->with('success', 'Tanaman berhasil dihapus!');
    }

    // =============================
    // EXPORT PDF
    // =============================
    public function exportPdf()
    {
        $plants = Plant::with('category')->get();

        $pdf = Pdf::loadView('plants.export_pdf', compact('plants'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('data_tanaman_plantify.pdf');
    }

    // =============================
    // EXPORT EXCEL
    // =============================
    public function exportExcel()
    {
        return Excel::download(new PlantsExport, 'data_tanaman_plantify.xlsx');
    }
}
