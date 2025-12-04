<?php

namespace App\Services;


use App\Repositories\WeatherRepository;
use Illuminate\Support\Facades\Http;

class WeatherService {

public function __construct(protected WeatherRepository $repository){} 

    private string $baseurl = 'http://api.weatherapi.com/v1';
    
    public function fetchWeather(string $location): array
    {
        $response = Http::get($this->baseurl . '/current.json',[
            'key' => env('API_KEY'),
            'q' => $location,
        ]);
        return $response->json();
    }

    public function storeWeather(string $location)
    {
        $apiData = $this->fetchWeather($location);

        $locationModel = $this->repository->createLocationData([
            'country' => $apiData['location']['country'],
            'city' => $apiData['location']['name'],
        ]);

        $conditionModel = $this->repository->createConditionData([
            'text' => $apiData['current']['condition']['text'],
            'icon' => $apiData['current']['condition']['icon'],
        ]);

        return $this->repository->createWeatherData([
            'location_id' => $locationModel->id,
            'condition_id' => $conditionModel->id,
            'temperature' => $apiData['current']['temp_c'],
            'feels_like' => $apiData['current']['feelslike_c'],
            'timestamp' => $apiData['current']['last_updated'],
        ]);
    }

}