<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
     public function index()
    {
        // Card jumlah data
        $jumlahKategori = Kategori::count();
        $jumlahBarang   = Barang::count();
        $jumlahMasuk    = BarangMasuk::sum('jumlah');
        $jumlahKeluar   = BarangKeluar::sum('jumlah');

        // Grafik Barang Masuk per bulan
        $barangMasuk = BarangMasuk::select(
                DB::raw('MONTH(tanggal_masuk) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Grafik Barang Keluar per bulan
        $barangKeluar = BarangKeluar::select(
                DB::raw('MONTH(tanggal_keluar) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('dashboard', compact(
            'jumlahKategori',
            'jumlahBarang',
            'jumlahMasuk',
            'jumlahKeluar',
            'barangMasuk',
            'barangKeluar'
        ));
    }
}
