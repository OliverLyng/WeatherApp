<?php

namespace App\Repositories;

use App\Models\Location;
use App\Models\Condition;
use App\Models\Weather;

class WeatherRepository
{

    /*

    I have made 3 tables in the database to ensure not duplicating the icons for the weather condition.
    One of the tables is for a specific location, to make it easier to search for data at a specific location. 

    */

    public function createWeatherData(array $weatherData): Weather
    {
        return Weather::create([
            'temperature' => $weatherData['temperature'],
            'feels_like' => $weatherData['feels_like'],
            'location_id' => $weatherData['location_id'],
            'condition_id' => $weatherData['condition_id'],
            'timestamp' => $weatherData['timestamp'],
        ]);
    }

    public function createLocationData(array $locationData): Location
    {
        return Location::firstOrCreate(
            [
                'country' => $locationData['country'],
                'city' => $locationData['city'],
            ]);
    }

    public function createConditionData(array $conditionData): Condition
    {
        return Condition::firstOrCreate(
            [
                'text' => $conditionData['text'],
                'icon' => $conditionData['icon'],
            ]);
    }
}
