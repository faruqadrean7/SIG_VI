<?php

use App\Http\Controllers\DeteksiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\VarietasController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

// Single route for Vue.js frontend
Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*')->name('app');

// API routes
Route::get('/api/stats', [HomeController::class, 'stats'])->name('stats');
Route::get('/provinsi', [HomeController::class, 'getProvinsi'])->name('provinsi.get');
Route::get('/kabupaten/{provinsiId}', [HomeController::class, 'getKabupaten'])->name('kabupaten.get');
Route::get('/kecamatan/{kabupatenId}', [HomeController::class, 'getKecamatan'])->name('kecamatan.get');
Route::get('/komoditas/{type}/{kecamatanId}', [HomeController::class, 'getKomoditasData'])->name('komoditas.get');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/kecamatan/detail/{id}', [HomeController::class, 'getKecamatanDetail'])->name('kecamatan.detail');

Route::get('/deteksi/gejala', [DeteksiController::class, 'getGejala'])->name('deteksi.gejala');
Route::post('/deteksi/diagnose', [DeteksiController::class, 'diagnosa'])->name('deteksi.diagnosa');
Route::post('/deteksi/submit', [DeteksiController::class, 'submitLaporan'])->name('deteksi.submit');
Route::get('/deteksi/tanaman', [DeteksiController::class, 'getTanaman'])->name('deteksi.tanaman');

Route::get('/varietas/search', [VarietasController::class, 'search'])->name('varietas.search');
Route::get('/varietas/detail/{id}', [VarietasController::class, 'detail'])->name('varietas.detail');

Route::get('/admin', function () {
    return redirect('/admin/login');
})->name('admin.redirect');

Route::get('/api-docs', function () {
    return view('api-docs');
})->name('api-docs');

Route::get('/test', function () {
    return response()->json([
        'message' => 'Web route test berhasil',
        'timestamp' => now(),
        'environment' => app()->environment()
    ]);
})->name('test');