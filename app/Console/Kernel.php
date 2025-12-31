<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     */
    protected $commands = [
        \App\Console\Commands\UpdateWeatherData::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run weather update every minute for testing
        $schedule->command('weather:update')->everyMinute();

        // run with country argument every five minutes
        // $schedule->command('weather:update', ['country' => 'Amman'])->everyFiveMinutes();

        //  log scheduler execution to debug
        $schedule->call(function () {
            \Illuminate\Support\Facades\Log::info('Scheduler ran at ' . now());
        })->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
