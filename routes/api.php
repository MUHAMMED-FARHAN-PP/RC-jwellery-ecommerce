<?php

use App\Http\Controllers\Api\KeralaGoldRateApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Kerala Gold Rate JSON API (Open Format / AKGSMA Live)
|--------------------------------------------------------------------------
*/
Route::get('/kerala-gold-rate', [KeralaGoldRateApiController::class, 'today'])->name('api.kerala_gold_rate');
Route::get('/kerala-gold-rate/today.json', [KeralaGoldRateApiController::class, 'today'])->name('api.kerala_gold_rate_json');
Route::get('/gold-rates', [KeralaGoldRateApiController::class, 'today'])->name('api.gold_rates');
Route::post('/kerala-gold-rate/sync', [KeralaGoldRateApiController::class, 'syncLive'])->name('api.kerala_gold_rate_sync');
