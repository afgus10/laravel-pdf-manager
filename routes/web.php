<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\CSVDatasController;

Route::get('/', function () {
    return view('welcome');
});
 
Route::get('/dokumen', [DokumenController::class, 'index'])
    ->name('dokumen.index');
 
Route::post('/dokumen', [DokumenController::class, 'store'])
    ->name('dokumen.store');
 
Route::get('/dokumen/{dokumen}/lihat', [DokumenController::class, 'show'])
    ->name('dokumen.show');
 
Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])
    ->name('dokumen.download');

Route::get('/dokumen/xlsheet', [CSVDatasController::class, 'index'])
    ->name('xlsheet.index');

Route::post('/dokumen/xlsheet/upload', [CSVDatasController::class, 'store'])
    ->name('xlsheet.store');

Route::get('/dokumen/xlsheet/export', [CSVDatasController::class, 'export'])
    ->name('xlsheet.export');
