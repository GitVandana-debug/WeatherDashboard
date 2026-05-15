@extends('layouts.app')

@section('content')
    @php
        $units = (string) env('OPENWEATHER_UNITS', 'metric');
        $unitLabel = $units === 'imperial' ? '°F' : '°C';
    @endphp

    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Favorites</h1>
                <p class="text-sm text-muted dark:text-d_muted">Save cities and quickly switch forecasts.</p>
            </div>
            <a href="{{ route('search') }}" class="inline-flex items-center justify-center rounded-xl px-4 py-2 bg-gradient-to-r from-brand to-brand2 text-white shadow-soft hover:opacity-95 transition">
                Add from search
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <aside class="lg:col-span-1">
            <div class="rounded-2xl border border-line dark:border-d_line p-5 bg-surface/70 dark:bg-d_surface2/60 shadow-soft dark:shadow-softDark mb-4">
                <h2 class="font-semibold mb-2">Manage Favorites</h2>

                <form method="POST" action="{{ route('favorites.add') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1" for="cityAdd">Add city</label>
                        <input id="cityAdd" name="city" type="text" value="{{ old('city') }}"
                            placeholder="e.g. Paris"
                            class="w-full rounded-xl border border-line dark:border-d_line bg-surface dark:bg-d_surface px-3 py-2.5 focus:outline-none focus:ring-4 focus:ring-brand/15"
                        >
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-ink text-white px-3 py-2.5 hover:opacity-95 dark:bg-white dark:text-ink transition">
                        Add
                    </button>
                </form>
            </div>

            @if($favorites->isEmpty())
                <div class="rounded-2xl border border-line dark:border-d_line p-5 bg-surface/70 dark:bg-d_surface2/60 shadow-soft dark:shadow-softDark">
                    <p class="text-sm text-muted dark:text-d_muted">
                        You have no favorites yet. Add a city above or use the search page.
                    </p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($favorites as $fav)
                        <div class="rounded-2xl border border-line dark:border-d_line bg-surface/70 dark:bg-d_surface2/60 p-4 shadow-soft dark:shadow-softDark">
                            <div class="flex items-start justify-between gap-3">
                                <a
                                    href="{{ route('favorites', ['favorite_id' => $fav->id]) }}"
                                    class="min-w-0"
                                >
                                    <div class="font-semibold text-sm truncate">
                                        {{ $fav->city_name }}
                                        @if($fav->country)
                                            <span class="font-normal text-muted dark:text-d_muted">({{ $fav->country }})</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-muted dark:text-d_muted">
                                        {{ $fav->latitude }}, {{ $fav->longitude }}
                                    </div>
                                </a>
                                <form method="POST" action="{{ route('favorites.remove', ['favorite' => $fav->id]) }}" onsubmit="return confirm('Remove this city from favorites?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 dark:text-red-400 text-sm hover:underline underline-offset-4">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </aside>

        <section class="lg:col-span-2">
            @if($error)
                <div class="mb-6 rounded-2xl border border-red-500/25 bg-red-500/10 px-4 py-3 text-red-900 dark:text-red-200">
                    {{ $error }}
                </div>
            @endif

            @if(!$selectedFavorite)
                <div class="rounded-2xl border border-line dark:border-d_line p-6 bg-surface/70 dark:bg-d_surface2/60 shadow-soft dark:shadow-softDark">
                    <h1 class="text-xl font-semibold mb-2">Favorite Weather</h1>
                    <p class="text-sm text-muted dark:text-d_muted">
                        Select a favorite city to view the forecast.
                    </p>
                </div>
            @else
                <div class="rounded-2xl border border-line dark:border-d_line p-5 bg-gradient-to-br from-surface/80 to-surface2/80 dark:from-d_surface2/70 dark:to-d_surface/70 shadow-soft dark:shadow-softDark mb-6">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">{{ $selectedFavorite->city_name }}@if($selectedFavorite->country) ({{ $selectedFavorite->country }})@endif</h1>
                            <p class="text-sm text-muted dark:text-d_muted">
                                Updated: {{ $weather ? ($weather['current']['time_local'] ?? '-') : '-' }}
                            </p>
                        </div>
                        <a href="{{ route('dashboard', ['favorite_id' => $selectedFavorite->id]) }}" class="rounded-xl border border-line dark:border-d_line bg-surface/70 dark:bg-d_surface2/60 px-4 py-2.5 hover:bg-ink/5 dark:hover:bg-white/10 transition">
                            Open Dashboard
                        </a>
                    </div>

                    @if($weather)
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="rounded-2xl border border-line dark:border-d_line p-4 bg-surface/80 dark:bg-d_surface2/60">
                                <div class="flex items-center gap-3">
                                    <div>
                                        <div class="text-xs tracking-wide uppercase text-muted dark:text-d_muted">Temperature</div>
                                        <div class="text-3xl font-semibold">{{ $weather['current']['temp'] }}{{ $unitLabel }}</div>
                                    </div>
                                </div>
                                <div class="text-sm mt-2 text-muted dark:text-d_muted">{{ $weather['current']['condition_main'] }}</div>
                            </div>
                            <div class="rounded-2xl border border-line dark:border-d_line p-4 bg-surface/80 dark:bg-d_surface2/60">
                                <div class="text-xs tracking-wide uppercase text-muted dark:text-d_muted">Humidity</div>
                                <div class="text-3xl font-semibold">{{ $weather['current']['humidity'] }}%</div>
                            </div>
                            <div class="rounded-2xl border border-line dark:border-d_line p-4 bg-surface/80 dark:bg-d_surface2/60">
                                <div class="text-xs tracking-wide uppercase text-muted dark:text-d_muted">Wind</div>
                                <div class="text-3xl font-semibold">{{ $weather['current']['wind_speed'] }} <span class="text-base font-medium text-muted dark:text-d_muted">{{ $units === 'imperial' ? 'mph' : 'm/s' }}</span></div>
                            </div>
                            <div class="rounded-2xl border border-line dark:border-d_line p-4 bg-surface/80 dark:bg-d_surface2/60">
                                <div class="text-xs tracking-wide uppercase text-muted dark:text-d_muted">Condition</div>
                                <div class="text-lg font-semibold leading-snug">{{ $weather['current']['condition_description'] ?: $weather['current']['condition_main'] }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                @if($weather)
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                        <div class="lg:col-span-2 rounded-2xl border border-line dark:border-d_line p-5 bg-surface/70 dark:bg-d_surface2/60 shadow-soft dark:shadow-softDark">
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <h2 class="font-semibold">Hourly trend</h2>
                                <span class="text-xs text-muted dark:text-d_muted">next 24 hours</span>
                            </div>
                            @php($labels = collect($weather['hourly'])->pluck('time_local'))
                            @php($temps = collect($weather['hourly'])->pluck('temp'))
                            <div class="relative h-80">
                                <canvas id="hourlyChartFav"></canvas>
                            </div>
                            <script>
                                (function () {
                                    const canvas = document.getElementById('hourlyChartFav');
                                    if (!canvas) return;
                                    const labels = @json($labels);
                                    const temps = @json($temps);
                                    const unitLabel = @json($unitLabel);

                                    const isDark = document.documentElement.classList.contains('dark');
                                    const grid = isDark ? 'rgba(255,255,255,0.10)' : 'rgba(2,6,23,0.06)';
                                    const tick = isDark ? 'rgba(226,232,240,0.70)' : 'rgba(71,85,105,0.80)';

                                    const chart = new Chart(canvas, {
                                        type: 'line',
                                        data: {
                                            labels: labels,
                                            datasets: [{
                                                label: 'Temperature (' + unitLabel + ')',
                                                data: temps,
                                                borderColor: 'rgb(79, 70, 229)',
                                                backgroundColor: 'rgba(79, 70, 229, 0.14)',
                                                tension: 0.25,
                                                pointRadius: 2,
                                            }]
                                        },
                                        options: {
                                            responsive: true,
                                            plugins: { legend: { display: false } },
                                            scales: {
                                                y: { grid: { color: grid }, ticks: { color: tick } },
                                                x: { grid: { display: false }, ticks: { color: tick } }
                                            }
                                        }
                                    });

                                    window.addEventListener('theme-changed', () => {
                                        const dark = document.documentElement.classList.contains('dark');
                                        const newGrid = dark ? 'rgba(255,255,255,0.10)' : 'rgba(2,6,23,0.06)';
                                        const newTick = dark ? 'rgba(226,232,240,0.70)' : 'rgba(71,85,105,0.80)';
                                        chart.options.scales.y.grid.color = newGrid;
                                        chart.options.scales.y.ticks.color = newTick;
                                        chart.options.scales.x.ticks.color = newTick;
                                        chart.update('none');
                                    });
                                })();
                            </script>
                        </div>

                        <div class="rounded-2xl border border-line dark:border-d_line p-5 bg-gradient-to-br from-surface/75 to-surface2/75 dark:from-d_surface2/65 dark:to-d_surface/65 shadow-soft dark:shadow-softDark">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-brand to-brand2 text-white flex items-center justify-center shadow-soft">AI</div>
                                <h2 class="font-semibold">Weather insight</h2>
                            </div>
                            <p class="text-sm text-muted dark:text-d_muted leading-relaxed">
                                {{ $insight ?? 'No insight available.' }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-line dark:border-d_line p-5 bg-surface/70 dark:bg-d_surface2/60 shadow-soft dark:shadow-softDark">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h2 class="font-semibold">Weekly outlook</h2>
                            <span class="text-xs text-muted dark:text-d_muted">7 days</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3">
                            @foreach($weather['daily'] as $day)
                                <div class="rounded-2xl border border-line/70 dark:border-d_line p-3.5 bg-surface/80 dark:bg-d_surface2/60 text-center">
                                    <div class="font-semibold text-sm">{{ $day['day_label'] }}</div>
                                    <div class="text-xs text-muted dark:text-d_muted">{{ $day['date'] }}</div>
                                    @if(!empty($day['icon']))
                                        <img class="w-10 h-10 mx-auto mt-2" src="https://openweathermap.org/img/wn/{{ $day['icon'] }}@2x.png" alt="">
                                    @endif
                                    <div class="mt-2 text-sm text-muted dark:text-d_muted">
                                        Min <span class="text-ink dark:text-d_ink font-semibold">{{ round($day['min_temp'], 1) }}</span>{{ $unitLabel }}
                                    </div>
                                    <div class="text-sm">
                                        Max <span class="font-semibold">{{ round($day['max_temp'], 1) }}</span>{{ $unitLabel }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection

