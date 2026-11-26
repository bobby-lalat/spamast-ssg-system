<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherService
{
    /** Current weather for Malita, cached 30 minutes. Falls back to the last good reading. */
    public function current(): ?array
    {
        $weather = Cache::remember('weather.current', now()->addMinutes(30), fn () => $this->fetch());

        return $weather ?? Cache::get('weather.last');
    }

    private function fetch(): ?array
    {
        try {
            $response = Http::timeout(3)->get(config('services.weather.url'), [
                'latitude' => config('services.weather.latitude'),
                'longitude' => config('services.weather.longitude'),
                'timezone' => 'Asia/Manila',
                'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code',
            ]);
        } catch (ConnectionException) {
            return null; // service unreachable: the dashboard still loads
        }

        if ($response->failed()) {
            return null;
        }

        $current = $response->json('current');

        if (! is_array($current)) {
            return null;
        }

        Cache::put('weather.last', $current, now()->addDay()); // backup for offline use

        return $current;
    }

    /** Turn an Open-Meteo weather code into a short text. */
    public function label(int|string|null $code): string
    {
        $code = (int) $code;

        return match (true) {
            $code === 0 => 'Clear',
            $code >= 1 && $code <= 3 => 'Partly Cloudy',
            $code === 45 || $code === 48 => 'Fog',
            $code >= 51 && $code <= 67 => 'Rain',
            $code >= 80 && $code <= 82 => 'Rain Showers',
            $code >= 95 && $code <= 99 => 'Thunderstorm',
            default => 'Unknown',
        };
    }
}
