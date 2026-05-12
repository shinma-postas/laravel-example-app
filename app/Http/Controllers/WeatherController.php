<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Weather\WttrWeatherService;
use Exception;

class WeatherController extends Controller
{
    public function __construct(
        private WttrWeatherService $weatherService
    ) {
        $this->weatherService = $weatherService;
    }

    public function __invoke(Request $request)
    {
        $city = $request->query('city', 'Tokyo');

        try {
            $weather = $this->weatherService->getCurrentWeather(city: $city);
        } catch (Exception $e) {
            return response("天気情報の取得に失敗しました。: {$e->getMessage()}", 500);
        }


        // 天気情報を表示するための文字列を作成
        $display = "現在の{$city}の天気は、気温: {$weather->temperature}°C、湿度: {$weather->humidity}%、状態: {$weather->condition}です。";

        // 取得した天気情報をレスポンスとして返す
        return response($display, 200);
    }
}
