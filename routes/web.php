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
});

require __DIR__.'/auth.php';
