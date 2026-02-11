<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\GoogleController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| GOOGLE AUTH
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update']);
});


    // MASTER DATA
    Route::resource('kategoris', KategoriController::class);
    Route::resource('barangs', BarangController::class);
    Route::resource('supplier', SupplierController::class);

    /*
    |--------------------------------------------------------------------------
    | BARANG MASUK
    |--------------------------------------------------------------------------
    */
    Route::get('/barang_masuk', [BarangMasukController::class, 'index'])
        ->name('barang_masuk.index');

    Route::get('/barang_masuk/create', [BarangMasukController::class, 'create'])
        ->name('barang_masuk.create');

    Route::post('/barang_masuk', [BarangMasukController::class, 'store'])
        ->name('barang_masuk.store');

    Route::get('/barang_masuk/{id}', [BarangMasukController::class, 'show'])
        ->name('barang_masuk.show');

    Route::get('/barang_masuk/{id}/edit', [BarangMasukController::class, 'edit'])
        ->name('barang_masuk.edit');

    Route::put('/barang_masuk/{id}', [BarangMasukController::class, 'update'])
        ->name('barang_masuk.update');

    Route::delete('/barang_masuk/{id}', [BarangMasukController::class, 'destroy'])
        ->name('barang_masuk.destroy');

    Route::get('/barang_masuk/export/pdf', [BarangMasukController::class, 'exportPdf'])
        ->name('barang_masuk.export.pdf');

    Route::get('/barang_masuk/export/excel', [BarangMasukController::class, 'exportExcel'])
        ->name('barang_masuk.export.excel');

    /*
    |--------------------------------------------------------------------------
    | BARANG KELUAR
    |--------------------------------------------------------------------------
    */
    Route::get('/barang_keluar', [BarangKeluarController::class, 'index'])
        ->name('barang_keluar.index');

    Route::get('/barang_keluar/create', [BarangKeluarController::class, 'create'])
        ->name('barang_keluar.create');

    Route::post('/barang_keluar', [BarangKeluarController::class, 'store'])
        ->name('barang_keluar.store');

    Route::get('/barang_keluar/{id}', [BarangKeluarController::class, 'show'])
        ->name('barang_keluar.show');

    Route::get('/barang_keluar/{id}/edit', [BarangKeluarController::class, 'edit'])
        ->name('barang_keluar.edit');

    Route::put('/barang_keluar/{id}', [BarangKeluarController::class, 'update'])
        ->name('barang_keluar.update');

    Route::delete('/barang_keluar/{id}', [BarangKeluarController::class, 'destroy'])
        ->name('barang_keluar.destroy');
});

/*
|--------------------------------------------------------------------------
| UTILITIES
|--------------------------------------------------------------------------
*/
Route::get('/refresh-captcha', function () {
    return response()->json(['captcha' => captcha_img()]);
})->name('refresh.captcha');

/*
|--------------------------------------------------------------------------
| TEST EMAIL (DEV ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/test-email', function () {
    Mail::raw('Ini email testing SMTP (Mailtrap)', function ($message) {
        $message->to('dummy@mail.com')
                ->subject('Tes SMTP');
    });

    return 'Email berhasil dikirim (cek Mailtrap)';
});
