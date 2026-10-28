<?php

use App\Http\Controllers\InvoiceExtractionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvoiceExtractionController::class, 'index'])->name('home');
Route::post('/extract', [InvoiceExtractionController::class, 'store'])->name('extract');
