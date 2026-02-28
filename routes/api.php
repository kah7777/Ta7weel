<?php

use App\Http\Controllers\CurrencyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/available_currencies', [CurrencyController::class, 'index']);
Route::get('/{base}', [CurrencyController::class, 'getCurrency']);
Route::get('/{base}/{date}', [CurrencyController::class, 'getCurrencyWithTime']);
Route::get('/transfer/{baseCurrency}/{targetCurrency}/{amount}', [CurrencyController::class, 'TransferToCurrency']);
