<?php
namespace App\Exports;

use App\Models\BarangMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BarangMasukExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return BarangMasuk::with(['barang','supplier'])->get()->map(function ($item) {
            return [
                $item->barang->NamaBarang ?? '-',
                $item->supplier->NamaSupplier ?? '-',
                $item->jumlah,
                $item->tanggal_masuk,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Barang',
            'Supplier',
            'Jumlah',
            'Tanggal Masuk'
        ];
    }
}
