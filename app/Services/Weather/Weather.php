<?php

namespace App\Services\Weather;

readonly class Weather
{
    public int $temperature;
    public int $humidity;
    public string $condition;

    public function __construct(int $temperature, int $humidity, string $condition)
    {
        $this->temperature = $temperature;
        $this->humidity = $humidity;
        $this->condition = $condition;
    }
}
