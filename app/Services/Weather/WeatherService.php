<?php

namespace App\Services\Weather;

use Illuminate\Container\Attributes\Bind;

interface WeatherService
{
    /**
     * Get the current weather information.
     *
     * @return Weather
     */
    #[Bind(WttrWeatherService::class)]
    public function getCurrentWeather(string $city): Weather;
}
