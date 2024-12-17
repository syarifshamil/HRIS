<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/cek', function () {
    return view('cek');
});
Route::get('/login2', function () {
    return view('auth.login2');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/data-pribadi', [App\Http\Controllers\DataPribadiController::class, 'index'])->name('data-pribadi.index');
    Route::put('/data-pribadi/{data_pribadi}', [App\Http\Controllers\DataPribadiController::class, 'update'])->name('data-pribadi.update');

    Route::resource('/lamaran', App\Http\Controllers\LamaranController::class);
    Route::resource('/karyawan', App\Http\Controllers\KaryawanController::class);
    Route::resource('/pelamar', App\Http\Controllers\PelamarController::class);

    Route::get('/job/export-excel', [App\Http\Controllers\JobController::class, 'export_excel'])->name('job.export_excel');
    Route::resource('/job', App\Http\Controllers\JobController::class);

    Route::get('/file-kontrak/{id}', [App\Http\Controllers\KontrakKerjaController::class, 'file_kontrak']);
    Route::resource('/kontrak-kerja', App\Http\Controllers\KontrakKerjaController::class);
    Route::resource('/activity', App\Http\Controllers\ActivityController::class);
    Route::resource('/evaluasi-kinerja', App\Http\Controllers\EvaluasiKinerjaController::class);
    Route::get('/evaluasi-kinerja/{id}/activities', [App\Http\Controllers\EvaluasiKinerjaController::class, 'getActivities'])->name('evaluasi-kinerja.activities');


    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'viewDashboard'])->name('dashboard');
    Route::get('/setting/hak-akses', [App\Http\Controllers\SettingController::class, 'hak_akses'])->name('akses.index');
    Route::get('/setting/hak-akses/{id}/edit', [App\Http\Controllers\SettingController::class, 'edit_akses'])->name('akses.edit');
    Route::put('/setting/hak-akses/{id}', [App\Http\Controllers\SettingController::class, 'update_akses'])->name('akses.update');
    Route::get('/setting/hak-akses/{id}', [App\Http\Controllers\SettingController::class, 'show_akses'])->name('akses.show');

    Route::get('/setting/perusahaan', [App\Http\Controllers\SettingController::class, 'perusahaan'])->name('perusahaan.index');
    Route::get('/setting/perusahaan/form', [App\Http\Controllers\SettingController::class, 'formPerusahaan'])->name('perusahaan.form');
    Route::post('/setting/perusahaan', [App\Http\Controllers\SettingController::class, 'storePerusahaan'])->name('perusahaan.store');
    Route::put('/setting/perusahaan/{id}', [App\Http\Controllers\SettingController::class, 'updatePerusahaan'])->name('perusahaan.update');
});

require __DIR__.'/auth.php';
