<?php

namespace App;

use App\Exceptions\WeatherApiException;
use App\Exceptions\WeatherRateLimitedException;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WeatherService
{
    private const FALLBACK_ONECALL_V2_STATUS_TRIGGER = 404;
    private const PAID_ONECALL_AUTH_HINT = 'One Call';

    public function getWeatherForCity(string $city): array
    {
        $location = $this->geocodeCity($city);
        $weather = $this->getWeatherForCoordinates((float) $location['lat'], (float) $location['lon']);

        $weather['location'] = $location + [
            'display_name' => $this->formatDisplayName($location),
        ];

        return $weather;
    }

    public function getWeatherForCoordinates(float $lat, float $lon): array
    {
        $units = $this->units();
        $cacheKey = $this->weatherCacheKey($lat, $lon, $units);

        return Cache::remember($cacheKey, now()->addMinutes($this->cacheMinutes()), function () use ($lat, $lon, $units) {
            $raw = $this->fetchOneCall($lat, $lon, $units);

            $timezoneOffset = (int) ($raw['timezone_offset'] ?? 0);

            $currentWeather = $raw['current']['weather'][0] ?? [];
            $current = [
                'time_local' => CarbonImmutable::createFromTimestampUTC((int) ($raw['current']['dt'] ?? time()))
                    ->addSeconds($timezoneOffset)
                    ->format('Y-m-d H:i'),
                'temp' => (float) ($raw['current']['temp'] ?? 0),
                'humidity' => (int) ($raw['current']['humidity'] ?? 0),
                'wind_speed' => (float) ($raw['current']['wind_speed'] ?? 0),
                'condition_main' => (string) ($currentWeather['main'] ?? 'Unknown'),
                'condition_description' => (string) ($currentWeather['description'] ?? ''),
                'icon' => (string) ($currentWeather['icon'] ?? ''),
            ];

            $hourly = collect($raw['hourly'] ?? [])
                ->take(24)
                ->map(function (array $hour) use ($timezoneOffset) {
                    $weather = $hour['weather'][0] ?? [];
                    return [
                        'time_local' => CarbonImmutable::createFromTimestampUTC((int) ($hour['dt'] ?? time()))
                            ->addSeconds($timezoneOffset)
                            ->format('H:i'),
                        'time_iso' => CarbonImmutable::createFromTimestampUTC((int) ($hour['dt'] ?? time()))
                            ->addSeconds($timezoneOffset)
                            ->toIso8601String(),
                        'temp' => (float) ($hour['temp'] ?? 0),
                        'humidity' => (int) ($hour['humidity'] ?? 0),
                        'wind_speed' => (float) ($hour['wind_speed'] ?? 0),
                        'icon' => (string) ($weather['icon'] ?? ''),
                        'condition_main' => (string) ($weather['main'] ?? 'Unknown'),
                    ];
                })
                ->values()
                ->all();

            $daily = collect($raw['daily'] ?? [])
                ->take(7)
                ->map(function (array $day) use ($timezoneOffset) {
                    $weather = $day['weather'][0] ?? [];
                    $temp = $day['temp'] ?? [];
                    return [
                        'date' => CarbonImmutable::createFromTimestampUTC((int) ($day['dt'] ?? time()))
                            ->addSeconds($timezoneOffset)
                            ->format('Y-m-d'),
                        'day_label' => CarbonImmutable::createFromTimestampUTC((int) ($day['dt'] ?? time()))
                            ->addSeconds($timezoneOffset)
                            ->format('D'),
                        'min_temp' => (float) (Arr::get($temp, 'min', 0)),
                        'max_temp' => (float) (Arr::get($temp, 'max', 0)),
                        'humidity' => (int) ($day['humidity'] ?? 0),
                        'wind_speed' => (float) (Arr::get($day, 'wind_speed', 0)),
                        'condition_main' => (string) ($weather['main'] ?? 'Unknown'),
                        'icon' => (string) ($weather['icon'] ?? ''),
                    ];
                })
                ->values()
                ->all();

            // Free-API fallback only provides 3-hour steps (fewer than 24 points).
            // Pad hourly labels so charts stay stable.
            if (count($hourly) > 0 && count($hourly) < 24) {
                $last = $hourly[count($hourly) - 1];
                while (count($hourly) < 24) {
                    $hourly[] = $last;
                }
            }

            return [
                'timezone_offset' => $timezoneOffset,
                'location' => [
                    'name' => 'Selected location',
                    'country' => null,
                    'lat' => $lat,
                    'lon' => $lon,
                ],
                'current' => $current,
                'hourly' => $hourly,
                'daily' => $daily,
            ];
        });
    }

    public function geocodeCity(string $city): array
    {
        $city = trim($city);
        if ($city === '') {
            throw new WeatherApiException('Please enter a city name.');
        }

        $cacheKey = $this->geoCacheKey($city);
        return Cache::remember($cacheKey, now()->addMinutes($this->cacheMinutes()), function () use ($city) {
            $apiKey = $this->apiKey();
            $units = $this->units();

            $baseUrl = rtrim((string) env('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org'), '/');
            $path = (string) env('OPENWEATHER_GEOCODE_PATH', '/geo/1.0/direct');

            $normalizedQuery = $this->normalizedCity($city);

            $response = Http::timeout(12)
                ->acceptJson()
                ->get($baseUrl . $path, [
                    'q' => $city,
                    'limit' => 1,
                    'appid' => $apiKey,
                ]);

            if ($response->status() === 429) {
                $retryAfter = (int) ($response->header('Retry-After')[0] ?? 0);
                throw new WeatherRateLimitedException('OpenWeather rate limit exceeded. Please wait a moment and try again.', $retryAfter);
            }

            if ($response->failed()) {
                $status = $response->status();
                $message = $this->extractErrorMessage($response) ?: 'Unable to resolve the city.';

                if ($status === 401) {
                    $message = $message !== ''
                        ? ('OpenWeather authorization failed: ' . $message)
                        : 'OpenWeather authorization failed. Please verify your API key and plan.';
                }

                throw new WeatherApiException($message, $status);
            }

            $results = $response->json();
            if (!is_array($results) || count($results) === 0) {
                throw new WeatherApiException('City not found. Try another spelling.');
            }

            $first = $results[0];
            $name = (string) ($first['name'] ?? $city);
            $country = $first['country'] ?? null;

            return [
                'name' => $name,
                'country' => $country,
                'lat' => (float) ($first['lat'] ?? 0),
                'lon' => (float) ($first['lon'] ?? 0),
                'normalized_city' => $this->normalizedCity($name . ($country ? ('|' . $country) : '')),
                'units' => $units,
            ];
        });
    }

    private function fetchOneCall(float $lat, float $lon, string $units): array
    {
        $apiKey = $this->apiKey();

        $baseUrl = rtrim((string) env('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org'), '/');
        $v3Path = (string) env('OPENWEATHER_ONECALL_V3_PATH', '/data/3.0/onecall');
        $v2Path = (string) env('OPENWEATHER_ONECALL_V2_PATH', '/data/2.5/onecall');
        $exclude = (string) env('OPENWEATHER_ONECALL_EXCLUDE', 'minutely,alerts');
        $lang = (string) env('OPENWEATHER_LANG', 'en');

        $params = [
            'lat' => $lat,
            'lon' => $lon,
            'units' => $units,
            'exclude' => $exclude,
            'appid' => $apiKey,
            'lang' => $lang,
        ];

        try {
            $response = $this->onecallRequest($baseUrl . $v3Path, $params);
            if ($response['ok'] === true) {
                return $response['data'];
            }

            // If v3 isn't supported for the account/key, try v2.
            if ($response['status'] === self::FALLBACK_ONECALL_V2_STATUS_TRIGGER) {
                $fallback = $this->onecallRequest($baseUrl . $v2Path, $params);
                if ($fallback['ok'] !== true) {
                    throw new WeatherApiException('Unable to fetch weather forecast from OpenWeather.');
                }
                return $fallback['data'];
            }

            throw new WeatherApiException('Unable to fetch weather forecast from OpenWeather.');
        } catch (WeatherApiException $e) {
            // Many users have a valid key but no One Call subscription.
            if ($e->statusCode === 401 && str_contains($e->getMessage(), self::PAID_ONECALL_AUTH_HINT)) {
                return $this->fetchFreeForecastBundle($lat, $lon, $units);
            }
            throw $e;
        }
    }

    /**
     * Fallback for accounts without One Call subscription:
     * - current: /data/2.5/weather
     * - forecast: /data/2.5/forecast (5 days / 3 hour steps)
     *
     * We then shape the output to match One Call structure so the UI stays the same.
     */
    private function fetchFreeForecastBundle(float $lat, float $lon, string $units): array
    {
        $apiKey = $this->apiKey();
        $baseUrl = rtrim((string) env('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org'), '/');
        $lang = (string) env('OPENWEATHER_LANG', 'en');

        $currentPath = (string) env('OPENWEATHER_CURRENT_PATH', '/data/2.5/weather');
        $forecastPath = (string) env('OPENWEATHER_FORECAST_PATH', '/data/2.5/forecast');

        $common = [
            'lat' => $lat,
            'lon' => $lon,
            'units' => $units,
            'appid' => $apiKey,
            'lang' => $lang,
        ];

        $currentRes = Http::timeout(14)->acceptJson()->get($baseUrl . $currentPath, $common);
        if ($currentRes->status() === 429) {
            $retryAfter = (int) ($currentRes->header('Retry-After')[0] ?? 0);
            throw new WeatherRateLimitedException('OpenWeather rate limit exceeded. Please wait a moment and try again.', $retryAfter);
        }
        if ($currentRes->failed()) {
            $status = $currentRes->status();
            $message = $this->extractErrorMessage($currentRes) ?: 'Unable to fetch current weather.';
            throw new WeatherApiException($message, $status);
        }

        $forecastRes = Http::timeout(14)->acceptJson()->get($baseUrl . $forecastPath, $common);
        if ($forecastRes->status() === 429) {
            $retryAfter = (int) ($forecastRes->header('Retry-After')[0] ?? 0);
            throw new WeatherRateLimitedException('OpenWeather rate limit exceeded. Please wait a moment and try again.', $retryAfter);
        }
        if ($forecastRes->failed()) {
            $status = $forecastRes->status();
            $message = $this->extractErrorMessage($forecastRes) ?: 'Unable to fetch forecast.';
            throw new WeatherApiException($message, $status);
        }

        $currentJson = (array) $currentRes->json();
        $forecastJson = (array) $forecastRes->json();

        $timezoneOffset = (int) ($currentJson['timezone'] ?? ($forecastJson['city']['timezone'] ?? 0));
        $currentWeather = $currentJson['weather'][0] ?? [];

        $current = [
            'dt' => (int) ($currentJson['dt'] ?? time()),
            'temp' => (float) Arr::get($currentJson, 'main.temp', 0),
            'humidity' => (int) Arr::get($currentJson, 'main.humidity', 0),
            'wind_speed' => (float) Arr::get($currentJson, 'wind.speed', 0),
            'weather' => [[
                'main' => (string) ($currentWeather['main'] ?? 'Unknown'),
                'description' => (string) ($currentWeather['description'] ?? ''),
                'icon' => (string) ($currentWeather['icon'] ?? ''),
            ]],
        ];

        $list = collect($forecastJson['list'] ?? [])
            ->filter(fn ($v) => is_array($v))
            ->values();

        // Hourly: we only have 3h steps; take next 24h (8 points).
        $hourly = $list->take(8)->map(function (array $item) {
            $w = $item['weather'][0] ?? [];
            return [
                'dt' => (int) ($item['dt'] ?? time()),
                'temp' => (float) Arr::get($item, 'main.temp', 0),
                'humidity' => (int) Arr::get($item, 'main.humidity', 0),
                'wind_speed' => (float) Arr::get($item, 'wind.speed', 0),
                'weather' => [[
                    'main' => (string) ($w['main'] ?? 'Unknown'),
                    'icon' => (string) ($w['icon'] ?? ''),
                ]],
            ];
        })->values()->all();

        // Daily: group 3h forecast into day buckets and compute min/max.
        $dailyBuckets = $list->groupBy(function (array $item) use ($timezoneOffset) {
            $ts = (int) ($item['dt'] ?? time());
            return CarbonImmutable::createFromTimestampUTC($ts)->addSeconds($timezoneOffset)->format('Y-m-d');
        });

        $daily = collect($dailyBuckets)->map(function ($items, $date) {
            $temps = collect($items)->map(fn ($it) => (float) Arr::get($it, 'main.temp', 0));
            $min = $temps->min() ?? 0;
            $max = $temps->max() ?? 0;

            // pick the weather icon from the middle of the day if possible
            $mid = collect($items)->values()->get((int) floor(max(0, count($items) - 1) / 2), []);
            $w = $mid['weather'][0] ?? [];

            return [
                'dt' => CarbonImmutable::parse($date)->timestamp,
                'temp' => ['min' => $min, 'max' => $max],
                'humidity' => (int) Arr::get($mid, 'main.humidity', 0),
                'wind_speed' => (float) Arr::get($mid, 'wind.speed', 0),
                'weather' => [[
                    'main' => (string) ($w['main'] ?? 'Unknown'),
                    'icon' => (string) ($w['icon'] ?? ''),
                ]],
            ];
        })->values();

        // Pad to 7 days if only 5 are available.
        if ($daily->count() > 0 && $daily->count() < 7) {
            $last = (array) $daily->last();
            while ($daily->count() < 7) {
                $copy = $last;
                $copy['dt'] = (int) ($copy['dt'] + 86400);
                $daily->push($copy);
            }
        }

        return [
            'timezone_offset' => $timezoneOffset,
            'current' => $current,
            'hourly' => $hourly,
            'daily' => $daily->take(7)->values()->all(),
        ];
    }

    private function onecallRequest(string $url, array $params): array
    {
        try {
            $response = Http::timeout(14)
                ->acceptJson()
                ->get($url, $params);

            $status = $response->status();

            if ($status === 429) {
                $retryAfter = (int) ($response->header('Retry-After')[0] ?? 0);
                throw new WeatherRateLimitedException('OpenWeather rate limit exceeded. Please wait a moment and try again.', $retryAfter);
            }

            if ($status === 401) {
                $message = $this->extractErrorMessage($response);
                throw new WeatherApiException(
                    $message !== ''
                        ? ('OpenWeather authorization failed: ' . $message)
                        : 'OpenWeather authorization failed. Please verify your API key and plan.',
                    $status
                );
            }

            if ($response->failed()) {
                return [
                    'ok' => false,
                    'status' => $status,
                    'data' => [],
                ];
            }

            return [
                'ok' => true,
                'status' => $status,
                'data' => $response->json(),
            ];
        } catch (WeatherApiException|WeatherRateLimitedException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new WeatherApiException('Unable to reach OpenWeatherMap right now.');
        }
    }

    private function apiKey(): string
    {
        $key = (string) env('OPENWEATHER_API_KEY', '');
        if ($key === '') {
            throw new WeatherApiException('OpenWeatherMap API key is missing. Set `OPENWEATHER_API_KEY` in your .env file.');
        }
        return $key;
    }

    private function cacheMinutes(): int
    {
        return (int) env('WEATHER_CACHE_MINUTES', 10);
    }

    private function units(): string
    {
        return (string) env('OPENWEATHER_UNITS', 'metric');
    }

    private function geoCacheKey(string $city): string
    {
        return 'weather:owm:geo:' . md5($this->normalizedCity($city));
    }

    private function weatherCacheKey(float $lat, float $lon, string $units): string
    {
        $latKey = round($lat, 4);
        $lonKey = round($lon, 4);
        return "weather:owm:onecall:{$latKey}:{$lonKey}:{$units}";
    }

    private function normalizedCity(string $value): string
    {
        $value = trim($value);
        $value = Str::of($value)->lower()->replaceMatches('/\s+/', ' ')->value();
        return $value;
    }

    private function extractErrorMessage($response): string
    {
        $json = $response->json();
        return (string) ($json['message'] ?? $json['error']['message'] ?? '');
    }

    private function formatDisplayName(array $location): string
    {
        $name = (string) ($location['name'] ?? '');
        $country = $location['country'] ?? null;
        return $country ? ($name . ', ' . $country) : $name;
    }
}
