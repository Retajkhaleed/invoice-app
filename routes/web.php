<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

Route::get('/invoice/create', [InvoiceController::class, 'create']);
Route::post('/invoice/generate', [InvoiceController::class, 'generate']);

