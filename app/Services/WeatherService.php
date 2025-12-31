<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherService
{


    protected $apiKey;
    protected $baseURL = 'https://api.openweathermap.org/data/2.5/weather';


    public function __construct()
    {
        $this->apiKey = config('service.weather.key');
    }


    function showWeather($country)
    {

        //return Cache::remember("weather_{$country}",now()->addMinutes(10),function() use ($country){
        $response = Http::get($this->baseURL, [
            'q' => $country,
            'appid' => env('WEATHER_API_KEY'),   // <--- IMPORTANT
            'units' => 'metric',
            'lang' => 'en'
        ]);


        //});
        //dd($response->body());   // raw response as string
        logger("Weather API called URL: " . $response->effectiveUri());
        logger("Weather API RAW response: " . $response->body());

        if ($response->failed()) {
            return ['error' => 'Failed to fetch weather data'];
        }

        return $response->json();
    }
}
