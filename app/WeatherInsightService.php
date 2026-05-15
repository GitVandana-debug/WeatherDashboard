<?php

namespace App;

use Illuminate\Support\Arr;

class WeatherInsightService
{
    public function generate(array $weather): string
    {
        $current = Arr::get($weather, 'current', []);
        $daily = Arr::get($weather, 'daily', []);
        $hourly = Arr::get($weather, 'hourly', []);

        $temp = (float) ($current['temp'] ?? 0);
        $humidity = (int) ($current['humidity'] ?? 0);
        $wind = (float) ($current['wind_speed'] ?? 0);
        $conditionMain = (string) ($current['condition_main'] ?? 'Unknown');

        $today = $daily[0] ?? [];
        $tomorrow = $daily[1] ?? [];

        $todayHigh = (float) ($today['max_temp'] ?? $temp);
        $tomorrowHigh = (float) ($tomorrow['max_temp'] ?? $todayHigh);
        $trend = $tomorrowHigh - $todayHigh;

        $topHourTemps = collect($hourly)
            ->take(6)
            ->pluck('temp')
            ->filter(fn ($v) => is_numeric($v))
            ->values()
            ->all();

        $next6Avg = count($topHourTemps) ? array_sum($topHourTemps) / count($topHourTemps) : $temp;

        $trendText = match (true) {
            $trend > 2 => 'It looks like it will get warmer tomorrow.',
            $trend < -2 => 'Expect cooler conditions tomorrow.',
            default => 'Temperatures look fairly steady over the next day.',
        };

        $comfortText = 'Right now it feels ' . $this->comfortDescriptor($temp, $humidity) . '.';

        $weatherText = match (true) {
            str_contains(strtolower($conditionMain), 'rain') => 'Rain is in the forecast. Consider carrying an umbrella.',
            str_contains(strtolower($conditionMain), 'thunder') => 'Thunder conditions are possible. Stay weather-aware and avoid open areas.',
            str_contains(strtolower($conditionMain), 'cloud') => 'Cloudy skies today—still a decent day for most plans.',
            str_contains(strtolower($conditionMain), 'clear') => 'Clear conditions right now. Great time to get outside.',
            default => 'Conditions may be changeable—check the hourly chart before heading out.',
        };

        $windText = $wind >= 12
            ? 'Winds are fairly strong (around ' . round($wind, 1) . '). Secure anything loose outside.'
            : 'Winds look manageable at the moment.';

        $nextText = $this->nextHoursDescriptor($temp, $next6Avg);

        return $weatherText . ' ' . $comfortText . ' ' . $windText . ' ' . $trendText . ' ' . $nextText;
    }

    private function comfortDescriptor(float $temp, int $humidity): string
    {
        if ($humidity >= 75 && $temp >= 20) {
            return 'muggy and humid';
        }
        if ($humidity >= 60 && $temp >= 25) {
            return 'warm with noticeable humidity';
        }
        if ($humidity <= 35) {
            return 'drier than usual';
        }
        return 'fairly comfortable';
    }

    private function nextHoursDescriptor(float $currentTemp, float $avgNext6): string
    {
        $diff = $avgNext6 - $currentTemp;
        return match (true) {
            $diff >= 2 => 'In the next few hours, temperatures are trending up.',
            $diff <= -2 => 'Temperatures should dip slightly over the next few hours.',
            default => 'Next few hours should feel relatively similar to now.',
        };
    }
}
