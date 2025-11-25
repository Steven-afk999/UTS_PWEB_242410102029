<?php

namespace App\Exports;

use App\Models\Plant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PlantsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Plant::with('category')->get()->map(function ($p) {
            return [
                'ID' => $p->id,
                'Nama Tanaman' => $p->name,
                'Kategori' => $p->category->name,
                'Harga' => $p->price,
                'Stok' => $p->stock,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Tanaman',
            'Kategori',
            'Harga',
            'Stok'
        ];
    }
}
