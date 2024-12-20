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
Route::get('/dash', function () {
    return view('dash');
});
Route::get('/r', function () {
    return view('auth.r');
});
Route::get('/l', function () {
    return view('auth.l');
});
Route::get('/login2', function () {
    return view('auth.login2');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware(['auth', 'role:Karyawan|Manager Divisi|HRD'])->group(function () {
//     Route::get('/file-kontrak/{id}', [App\Http\Controllers\KontrakKerjaController::class, 'file_kontrak']);
//     Route::resource('/kontrak-kerja', App\Http\Controllers\KontrakKerjaController::class);
//     Route::resource('/activity', App\Http\Controllers\ActivityController::class);
//     Route::resource('/evaluasi-kinerja', App\Http\Controllers\EvaluasiKinerjaController::class);
//     Route::get('/evaluasi-kinerja/{id}/activities', [App\Http\Controllers\EvaluasiKinerjaController::class, 'getActivities'])->name('evaluasi-kinerja.activities');
// });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/data-pribadi', [App\Http\Controllers\DataPribadiController::class, 'index'])->name('data-pribadi.index');
    Route::put('/data-pribadi/{data_pribadi}', [App\Http\Controllers\DataPribadiController::class, 'update'])->name('data-pribadi.update');

    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:Pelamar|HRD|Karyawan|Manager Divisi')->group(function () {
        Route::get('/job', [App\Http\Controllers\JobController::class, 'index'])->name('job.index');
        Route::get('/job/create', [App\Http\Controllers\JobController::class, 'create'])->name('job.create');
        Route::post('/job', [App\Http\Controllers\JobController::class, 'store'])->name('job.store');
        Route::get('/job/{job}', [App\Http\Controllers\JobController::class, 'show'])->name('job.show');

        Route::get('/lamaran', [App\Http\Controllers\LamaranController::class, 'index'])->name('lamaran.index');
        Route::get('/lamaran/create', [App\Http\Controllers\LamaranController::class, 'create'])->name('lamaran.create');
        Route::post('/lamaran', [App\Http\Controllers\LamaranController::class, 'store'])->name('lamaran.store');
        Route::get('/lamaran/{lamaran}', [App\Http\Controllers\LamaranController::class, 'show'])->name('lamaran.show');
    });

    Route::middleware('role:Manager Divisi|Karyawan|HRD')->group(function () {
        Route::put('/lamaran/{lamaran}', [App\Http\Controllers\LamaranController::class, 'update'])->name('lamaran.update');

        Route::get('/kontrak-kerja', [App\Http\Controllers\KontrakKerjaController::class, 'index'])->name('kontrak-kerja.index');
        Route::get('/kontrak-kerja/create-kontrak', [App\Http\Controllers\KontrakKerjaController::class, 'create'])->name('kontrak-kerja.create');
        Route::get('/kontrak-kerja/{kontrakKerja}', [App\Http\Controllers\KontrakKerjaController::class, 'show'])->name('kontrak-kerja.show');
        Route::get('/file-kontrak/{id}', [App\Http\Controllers\KontrakKerjaController::class, 'file_kontrak'])->name('kontrak-kerja.file');

        Route::get('/activity/export/pdf', [App\Http\Controllers\ActivityController::class, 'export_pdf'])->name('activity.pdf');
        Route::get('/activity/export/excel', [App\Http\Controllers\ActivityController::class, 'export_excel'])->name('activity.excel');
        Route::resource('/activity', App\Http\Controllers\ActivityController::class);
        Route::get('evaluasi-kinerja', [App\Http\Controllers\EvaluasiKinerjaController::class, 'index'])->name('evaluasi-kinerja.index');
        Route::get('evaluasi-kinerja/{evaluasiKinerja}', [App\Http\Controllers\EvaluasiKinerjaController::class, 'show'])->name('evaluasi-kinerja.show');
    });

    Route::middleware('role:Manager Divisi|HRD')->group(function () {
        Route::get('/evaluasi-kinerja/export/pdf', [App\Http\Controllers\EvaluasiKinerjaController::class, 'export_pdf'])->name('evaluasi-kinerja.pdf');
        Route::get('/evaluasi-kinerja/export/excel', [App\Http\Controllers\EvaluasiKinerjaController::class, 'export_excel'])->name('evaluasi-kinerja.excel');
        Route::get('evaluasi-kinerja/{evaluasiKinerja}/edit', [App\Http\Controllers\EvaluasiKinerjaController::class, 'edit'])->name('evaluasi-kinerja.edit');
        Route::put('evaluasi-kinerja/{evaluasiKinerja}', [App\Http\Controllers\EvaluasiKinerjaController::class, 'update'])->name('evaluasi-kinerja.update');
    });
    
    Route::middleware('role:HRD')->group(function () {
        Route::get('/job/export/pdf', [App\Http\Controllers\JobController::class, 'export_pdf'])->name('job.pdf');
        Route::get('/job/export/excel', [App\Http\Controllers\JobController::class, 'export_excel'])->name('job.excel');
        Route::get('/job/{job}/edit', [App\Http\Controllers\JobController::class, 'edit'])->name('job.edit');
        Route::put('/job/{job}', [App\Http\Controllers\JobController::class, 'update'])->name('job.update');
        Route::delete('/job/{job}', [App\Http\Controllers\JobController::class, 'destroy'])->name('job.destroy');
        
        Route::get('/lamaran/export/pdf', [App\Http\Controllers\LamaranController::class, 'export_pdf'])->name('lamaran.pdf');
        Route::get('/lamaran/export/excel', [App\Http\Controllers\LamaranController::class, 'export_excel'])->name('lamaran.excel');
        Route::get('/lamaran/{lamaran}/edit', [App\Http\Controllers\LamaranController::class, 'edit'])->name('lamaran.edit');
        Route::delete('/lamaran/{lamaran}', [App\Http\Controllers\LamaranController::class, 'destroy'])->name('lamaran.destroy');
        
        Route::get('/kontrak-kerja/export/pdf', [App\Http\Controllers\KontrakKerjaController::class, 'export_pdf'])->name('kontrak-kerja.pdf');
        Route::get('/kontrak-kerja/export/excel', [App\Http\Controllers\KontrakKerjaController::class, 'export_excel'])->name('kontrak-kerja.excel');
        Route::post('/kontrak-kerja', [App\Http\Controllers\KontrakKerjaController::class, 'store'])->name('kontrak-kerja.store');
        Route::get('/kontrak-kerja/{kontrakKerja}/edit', [App\Http\Controllers\KontrakKerjaController::class, 'edit'])->name('kontrak-kerja.edit');
        Route::put('/kontrak-kerja/{kontrakKerja}', [App\Http\Controllers\KontrakKerjaController::class, 'update'])->name('kontrak-kerja.update');
        Route::delete('/kontrak-kerja/{kontrakKerja}', [App\Http\Controllers\KontrakKerjaController::class, 'destroy'])->name('kontrak-kerja.destroy');

        Route::get('/karyawan/export/excel', [App\Http\Controllers\KaryawanController::class, 'export_excel'])->name('karyawan.excel');
        Route::resource('/karyawan', App\Http\Controllers\KaryawanController::class);
        Route::get('/calon-karyawan/export/excel', [App\Http\Controllers\CalonKaryawanController::class, 'export_excel'])->name('calon-karyawan.excel');
        Route::resource('/calon-karyawan', App\Http\Controllers\CalonKaryawanController::class);
        Route::get('/pelamar/export/excel', [App\Http\Controllers\PelamarController::class, 'export_excel'])->name('pelamar.excel');
        Route::resource('/pelamar', App\Http\Controllers\PelamarController::class);
        
        Route::get('/hak-akses/export/pdf', [App\Http\Controllers\SettingController::class, 'export_pdf'])->name('hak-akses.pdf');
        Route::get('/hak-akses/export/excel', [App\Http\Controllers\SettingController::class, 'akses_excel'])->name('hak-akses.excel');
        Route::get('/setting/hak-akses', [App\Http\Controllers\SettingController::class, 'hak_akses'])->name('akses.index');
        Route::get('/setting/hak-akses/{id}/edit', [App\Http\Controllers\SettingController::class, 'edit_akses'])->name('akses.edit');
        Route::put('/setting/hak-akses/{id}', [App\Http\Controllers\SettingController::class, 'update_akses'])->name('akses.update');
        Route::get('/setting/hak-akses/{id}', [App\Http\Controllers\SettingController::class, 'show_akses'])->name('akses.show');
        
        Route::get('/setting/perusahaan', [App\Http\Controllers\SettingController::class, 'perusahaan'])->name('perusahaan.index');
        Route::get('/setting/perusahaan/form', [App\Http\Controllers\SettingController::class, 'formPerusahaan'])->name('perusahaan.form');
        Route::post('/setting/perusahaan', [App\Http\Controllers\SettingController::class, 'storePerusahaan'])->name('perusahaan.store');
        Route::put('/setting/perusahaan/{id}', [App\Http\Controllers\SettingController::class, 'updatePerusahaan'])->name('perusahaan.update');
    });
});

require __DIR__.'/auth.php';
