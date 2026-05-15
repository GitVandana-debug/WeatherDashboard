<?php

namespace App\Http\Controllers;

use App\Exceptions\WeatherApiException;
use App\Exceptions\WeatherRateLimitedException;
use App\Models\FavoriteCity;
use App\WeatherInsightService;
use App\WeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeatherController extends Controller
{
    public function dashboard(Request $request, WeatherService $weatherService, WeatherInsightService $insightService)
    {
        $userId = Auth::id();
        $favorites = FavoriteCity::query()
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $selectedFavoriteId = $request->query('favorite_id');
        $selectedFavorite = $selectedFavoriteId
            ? $favorites->firstWhere('id', (int) $selectedFavoriteId)
            : $favorites->first();

        $weather = null;
        $insight = null;
        $error = null;

        if ($selectedFavorite) {
            try {
                $weather = $weatherService->getWeatherForCoordinates(
                    (float) $selectedFavorite->latitude,
                    (float) $selectedFavorite->longitude
                );
                $insight = $insightService->generate($weather);
            } catch (WeatherRateLimitedException $e) {
                $error = $e->getMessage();
            } catch (WeatherApiException $e) {
                $error = $e->getMessage();
            }
        }

        return view('weather.dashboard', [
            'favorites' => $favorites,
            'selectedFavorite' => $selectedFavorite,
            'weather' => $weather,
            'insight' => $insight,
            'error' => $error,
        ]);
    }

    public function search(Request $request, WeatherService $weatherService, WeatherInsightService $insightService)
    {
        $favorites = FavoriteCity::query()
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $city = trim((string) $request->input('city', ''));

        $weather = null;
        $insight = null;
        $error = null;

        $alreadyFavorite = false;

        if ($city !== '') {
            try {
                $weather = $weatherService->getWeatherForCity($city);
                $insight = $insightService->generate($weather);

                $lat = (float) $weather['location']['lat'];
                $lon = (float) $weather['location']['lon'];

                $alreadyFavorite = $favorites->contains(function (FavoriteCity $favorite) use ($lat, $lon) {
                    return abs((float) $favorite->latitude - $lat) < 0.0002
                        && abs((float) $favorite->longitude - $lon) < 0.0002;
                });
            } catch (WeatherRateLimitedException $e) {
                $error = $e->getMessage();
            } catch (WeatherApiException $e) {
                $error = $e->getMessage();
            }
        }

        return view('weather.search', [
            'city' => $city,
            'favorites' => $favorites,
            'weather' => $weather,
            'insight' => $insight,
            'error' => $error,
            'alreadyFavorite' => $alreadyFavorite,
        ]);
    }

    public function favorites(Request $request, WeatherService $weatherService, WeatherInsightService $insightService)
    {
        $userId = Auth::id();
        $favorites = FavoriteCity::query()
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $selectedFavoriteId = $request->query('favorite_id');
        $selectedFavorite = $selectedFavoriteId
            ? $favorites->firstWhere('id', (int) $selectedFavoriteId)
            : $favorites->first();

        $weather = null;
        $insight = null;
        $error = null;

        if ($selectedFavorite) {
            try {
                $weather = $weatherService->getWeatherForCoordinates(
                    (float) $selectedFavorite->latitude,
                    (float) $selectedFavorite->longitude
                );
                $insight = $insightService->generate($weather);
            } catch (WeatherRateLimitedException $e) {
                $error = $e->getMessage();
            } catch (WeatherApiException $e) {
                $error = $e->getMessage();
            }
        }

        return view('weather.favorites', [
            'favorites' => $favorites,
            'selectedFavorite' => $selectedFavorite,
            'weather' => $weather,
            'insight' => $insight,
            'error' => $error,
        ]);
    }

    public function favoritesAdd(Request $request, WeatherService $weatherService)
    {
        $request->validate([
            'city' => ['required', 'string', 'min:2', 'max:120'],
        ]);

        $city = trim((string) $request->input('city', ''));

        try {
            $location = $weatherService->geocodeCity($city);

            $existing = FavoriteCity::query()
                ->where('user_id', Auth::id())
                ->whereRaw('ABS(latitude - ?) < 0.0002', [$location['lat']])
                ->whereRaw('ABS(longitude - ?) < 0.0002', [$location['lon']])
                ->first();

            if ($existing) {
                return redirect()->route('favorites')
                    ->with('status', 'City is already in your favorites.');
            }

            FavoriteCity::query()->create([
                'user_id' => Auth::id(),
                'city_name' => $location['name'],
                'normalized_city' => $location['normalized_city'],
                'country' => $location['country'] ?? null,
                'latitude' => $location['lat'],
                'longitude' => $location['lon'],
            ]);

            return redirect()->route('favorites')->with('status', 'Added to favorites.');
        } catch (WeatherRateLimitedException $e) {
            return back()->withErrors(['city' => $e->getMessage()]);
        } catch (WeatherApiException $e) {
            return back()->withErrors(['city' => $e->getMessage()]);
        }
    }

    public function favoritesRemove(Request $request, FavoriteCity $favorite)
    {
        $this->authorizeFavoriteAccess($favorite);

        $favorite->delete();

        return redirect()->route('favorites')->with('status', 'Removed from favorites.');
    }

    private function authorizeFavoriteAccess(FavoriteCity $favorite): void
    {
        abort_unless(
            (int) $favorite->user_id === (int) Auth::id(),
            403,
            'Unauthorized.'
        );
    }
}
