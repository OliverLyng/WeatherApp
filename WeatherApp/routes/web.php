<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

Route::get('/', [WeatherController::class,'index']);
Route::get('/{location}',[WeatherController::class,'searchCity'])->name('weather.show');
