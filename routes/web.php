<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductionController;

// Halaman utama
Route::get('/', [ProductionController::class, 'index'])->name('production.index');

// Preview Print (Buka di tab baru)
Route::get('/production/print/{id}', [ProductionController::class, 'print'])->name('production.print');

// Download PDF langsung
Route::get('/production/download/{id}', [ProductionController::class, 'download'])->name('production.download');