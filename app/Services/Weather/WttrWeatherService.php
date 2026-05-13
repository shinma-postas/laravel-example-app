<?php

namespace App\Services\Weather;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Override;

class WttrWeatherService implements WeatherService
{
    #[Override]
    public function getCurrentWeather(string $city = 'Tokyo'): Weather
    {
        $apiResponse = Http::get("https://wttr.in/{$city}?format=j1&lang=ja");

        if ($apiResponse->failed()) {
            throw new Exception($apiResponse->status() . $apiResponse->body());
        }

        $jsonData = $apiResponse->json();

        $data = [
            'temperature' => $jsonData['current_condition'][0]['FeelsLikeC'],
            'humidity' => $jsonData['current_condition'][0]['humidity'],
            'weather' => $jsonData['current_condition'][0]['lang_ja'][0]['value'],
        ];

        // データのバリデーション
        $validator = Validator::make($data, [
            'temperature' => 'required|int',
            'humidity' => 'required|int',
            'weather' => 'required|string'
        ]);

        if ($validator->fails()) {
            throw new Exception('validation error' . $validator->errors());
        }

        $validated = $validator->validated();

        return new Weather(
            $validated['temperature'],
            $validated['humidity'],
            $validated['weather']
        );
    }
}
