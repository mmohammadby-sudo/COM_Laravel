<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WeatherService;
use App\Models\Weather; 
use Illuminate\Support\Facades\Log;


class UpdateWeatherData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'weather:update {country?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update local weather data from external API daily';


    protected WeatherService $weatherService;
    public function __construct(WeatherService $weatherService)
    {
        parent::__construct();
        $this->weatherService = $weatherService;
    }



    /**
     * Execute the console command.
     */
    public function handle()
    {
        $country = $this->argument('country') ?? 'Jordan';

        $this->info("Fetching weather data for {$country}...");

        $data = $this->weatherService->showWeather($country);

         if (isset($data['error'])) {
            $this->error($data['error']);
            Log::error('Weather update failed in ', ['country' => $country, 'error' => $data['error']]);
            return Command::FAILURE;
        
        }

    
        // Weather::updateOrCreate(///ito save the data in db
        //     ['country' => $country],
        //     [
        //         'temperature' => $data['main']['temp'] ?? null,
        //         'description' => $data['weather'][0]['description'] ?? null,
        //         'humidity'    => $data['main']['humidity'] ?? null,
        //     ]
        // );

        $this->info("Weather data for {$country} updated successfully.");
        return Command::SUCCESS;
    }
}
