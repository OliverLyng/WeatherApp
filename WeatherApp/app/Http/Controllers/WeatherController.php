<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use App\Models\Weather;


class WeatherController extends Controller
{

    public function index(WeatherService $service)
    {
        $weatherBerlin = $service->storeWeather('Berlin');
        $weatherCopenhagen = $service->storeWeather('Copenhagen');
        $weatherParis = $service->storeWeather('Paris');

        return view('frontpage',[
            'weatherBerlin' => $weatherBerlin,
            'weatherCopenhagen' => $weatherCopenhagen,
            'weatherParis' => $weatherParis,
        ]);
    }


    public function searchCity(string $location, WeatherService $service)
    {
        $weather = $service->storeWeather($location);

        $history = Weather::with(['condition'])->where('location_id',$weather->location_id)->orderBy('timestamp','desc')->get();
        return view('city',
        ['weather' => $weather,
        'history'=>$history,]);
    }
}
