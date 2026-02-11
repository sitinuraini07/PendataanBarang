<?php

namespace App\Providers;

use App\Models\Kategori;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::share([
            'jumlahKategori' => Kategori::count(),
            'jumlahMasuk' => BarangMasuk::count(),
            'jumlahKeluar' => BarangKeluar::count(),
            'barangMasuk' => BarangMasuk::sum('jumlah'),
            'barangKeluar' => BarangKeluar::sum('jumlah'),
        ]);
    }
}
