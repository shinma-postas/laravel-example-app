<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function __invoke(Request $request)
    {
        $city = $request->query('city', 'Tokyo');

        // wttr.inのAPIを呼び出して、東京の現在の天気情報を取得する例
        // https://github.com/chubin/wttr.in
        $url = "https://wttr.in/{$city}?format=j1&lang=ja";
        $apiResponse = Http::get($url);
        if ($apiResponse->failed()) {
            return response('天気情報の取得に失敗しました。', 500);
        }
        $data = $apiResponse->json();
        $weather = $data["current_condition"][0]["lang_ja"][0]["value"] ?? '不明';
        $temperature = $data["current_condition"][0]["FeelsLikeC"] ?? '不明';
        $humidity = $data["current_condition"][0]["humidity"] ?? '不明';


        // 天気情報を表示するための文字列を作成
        $display = "現在の{$city}の天気は、気温: {$temperature}°C、湿度: {$humidity}%、状態: {$weather}です。";

        // 取得した天気情報をレスポンスとして返す
        return response($display, 200);
    }
}
