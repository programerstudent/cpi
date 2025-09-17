<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\CPIController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganCPIController;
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

route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Dashboard
Route::get('/dashboard', [CPIController::class, 'index'])->name('dashboard');

// ================== Kriteria ==================

Route::resource('kriteria', KriteriaController::class);
Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
Route::get('kriteria/{kriteria}/subkriteria/create', [SubkriteriaController::class, 'create'])->name('subkriteria.create');
Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');


// ================== Sub Kriteria ==================
Route::get('/subkriteria/create/{kriteria}', [SubKriteriaController::class, 'create'])->name('subkriteria.create');
Route::get('/subkriteria/{kriteria}/subkriteria', [SubKriteriaController::class, 'index'])->name('subkriteria.index');
Route::get('/subkriteria/{id}/edit', [SubKriteriaController::class, 'edit'])->name('subkriteria.edit');
Route::put('/subkriteria/{id}', [SubkriteriaController::class, 'update'])->name('subkriteria.update');
Route::post('/subkriteria', [SubKriteriaController::class, 'store'])->name('subkriteria.store');
Route::delete('/subkriteria/{id}', [SubKriteriaController::class, 'destroy'])->name('subkriteria.destroy');

// ================== Alternatif ==================
Route::resource('alternatif', AlternatifController::class);

// ================== Penilaian ==================
Route::get('penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::get('penilaian/{alternatif_id}/create', [PenilaianController::class, 'create'])->name('penilaian.create');
Route::post('penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');
Route::get('penilaian/{penilaian}/edit', [PenilaianController::class, 'edit'])->name('penilaian.edit');
Route::put('penilaian/{penilaian}', [PenilaianController::class, 'update'])->name('penilaian.update');
Route::delete('penilaian/{penilaian}', [PenilaianController::class, 'destroy'])->name('penilaian.destroy');

// ================== Perhitungan CPI ==================
Route::get('hitung-cpi', [CpiController::class, 'hitung'])->name('hitung.cpi');
Route::get('hasil-cpi', [CpiController::class, 'hasil'])->name('hasil.cpi');
