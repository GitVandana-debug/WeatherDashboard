@extends('layouts.app')

@section('content')
    @php
        $units = (string) env('OPENWEATHER_UNITS', 'metric');
        $unitLabel = $units === 'imperial' ? '°F' : '°C';
    @endphp

    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-300 dark:via-purple-300 dark:to-pink-300 bg-clip-text text-transparent">🔍 Search</h1>
                <p class="text-sm text-slate-700 dark:text-slate-300">Find any city and view the forecast.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl px-4 py-2 border-2 border-purple-200 dark:border-purple-700 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-slate-900/50 dark:to-blue-900/50 hover:shadow-lg dark:hover:shadow-lg transition">
                Back to dashboard
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="rounded-2xl border-2 border-purple-200 dark:border-purple-700 p-5 bg-gradient-to-br from-blue-50/70 to-purple-50/70 dark:from-blue-950/50 dark:to-purple-950/50 shadow-lg dark:shadow-xl">
                <h2 class="font-semibold bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent mb-2">🌍 City Search</h2>

                <form method="GET" action="{{ route('search') }}" class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1" for="city">City</label>
                        <input id="city" name="city" type="text" value="{{ $city }}"
                            placeholder="e.g. New York"
                            class="w-full rounded-xl border-2 border-purple-200 dark:border-purple-700 bg-white/70 dark:bg-slate-900/50 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-900 dark:text-white placeholder-slate-500 dark:placeholder-slate-400"
                        >
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-500 text-white px-3 py-2.5 hover:shadow-lg dark:hover:shadow-lg transition font-medium">
                        🔍 Search
                    </button>
                </form>

                <div class="mt-5 text-sm text-slate-700 dark:text-slate-300">
                    💡 Tip: favorites are matched by coordinates, not exact spelling.
                </div>
            </div>

            @auth
                @if($weather && !$alreadyFavorite)
                    <div class="mt-4 rounded-2xl border-2 border-purple-200 dark:border-purple-700 p-5 bg-gradient-to-br from-pink-50/70 to-purple-50/70 dark:from-pink-950/50 dark:to-purple-950/50 shadow-lg dark:shadow-xl">
                        <h3 class="font-semibold bg-gradient-to-r from-pink-600 to-purple-600 dark:from-pink-300 dark:to-purple-300 bg-clip-text text-transparent mb-2">⭐ Save to favorites</h3>
                        <form method="POST" action="{{ route('favorites.add') }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="city" value="{{ $city }}">
                            <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-pink-600 to-purple-600 text-white px-3 py-2.5 hover:shadow-lg dark:hover:shadow-lg transition font-medium">
                                ✨ Add {{ $weather['location']['name'] }}
                            </button>
                        </form>
                    </div>
                @elseif($weather && $alreadyFavorite)
                    <div class="mt-4 rounded-2xl border-2 border-green-200 dark:border-green-700 p-5 bg-gradient-to-br from-green-50/70 to-emerald-50/70 dark:from-green-950/50 dark:to-emerald-950/50 shadow-lg dark:shadow-xl">
                        <h3 class="font-semibold text-green-900 dark:text-green-200 mb-1">✓ Already in Favorites</h3>
                        <p class="text-sm text-green-800 dark:text-green-300">
                            {{ $weather['location']['name'] }} is already saved.
                        </p>
                    </div>
                @endif
            @endauth
        </div>

        <div class="lg:col-span-2">
            @if($error)
                <div class="mb-6 rounded-2xl border-2 border-red-300 dark:border-red-700 bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-950/40 dark:to-orange-950/40 px-4 py-3 text-red-900 dark:text-red-200 shadow-lg dark:shadow-lg">
                    ⚠️ {{ $error }}
                </div>
            @endif

            @if(!$weather)
                <div class="rounded-2xl border-2 border-purple-200 dark:border-purple-700 p-6 bg-gradient-to-br from-white/60 via-blue-50/60 to-purple-50/60 dark:from-slate-900/40 dark:via-blue-900/40 dark:to-purple-900/40 shadow-lg dark:shadow-xl">
                    <h1 class="text-xl font-semibold bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent mb-2">🔍 Search for a city</h1>
                    <p class="text-sm text-slate-700 dark:text-slate-300">
                        Search for a city to load current conditions, an hourly forecast, and a 7-day outlook.
                    </p>
                </div>
            @else
                <div class="rounded-2xl border-2 border-purple-200 dark:border-purple-700 p-5 bg-gradient-to-br from-blue-50/60 via-purple-50/60 to-pink-50/60 dark:from-blue-950/30 dark:via-purple-950/30 dark:to-pink-950/30 shadow-lg dark:shadow-xl mb-6">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-300 dark:via-purple-300 dark:to-pink-300 bg-clip-text text-transparent">{{ $weather['location']['display_name'] ?? $weather['location']['name'] }}</h1>
                            <p class="text-sm text-slate-700 dark:text-slate-300">
                                Updated: {{ $weather['current']['time_local'] }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="rounded-2xl border-2 border-blue-200 dark:border-blue-700 p-4 bg-gradient-to-br from-blue-50/70 to-cyan-50/70 dark:from-blue-950/50 dark:to-cyan-950/50">
                            <div class="flex items-center gap-3">
                                <div>
                                    <div class="text-xs tracking-wide uppercase text-slate-600 dark:text-slate-400 font-semibold">Temperature</div>
                                    <div class="text-3xl font-bold text-blue-600 dark:text-blue-300">{{ $weather['current']['temp'] }}{{ $unitLabel }}</div>
                                </div>
                            </div>
                            <div class="text-sm mt-2 text-slate-700 dark:text-slate-300">{{ $weather['current']['condition_main'] }}</div>
                        </div>

                        <div class="rounded-2xl border-2 border-purple-200 dark:border-purple-700 p-4 bg-gradient-to-br from-purple-50/70 to-pink-50/70 dark:from-purple-950/50 dark:to-pink-950/50">
                            <div class="text-xs tracking-wide uppercase text-slate-600 dark:text-slate-400 font-semibold">Humidity</div>
                            <div class="text-3xl font-bold text-purple-600 dark:text-purple-300">{{ $weather['current']['humidity'] }}%</div>
                        </div>

                        <div class="rounded-2xl border-2 border-pink-200 dark:border-pink-700 p-4 bg-gradient-to-br from-pink-50/70 to-orange-50/70 dark:from-pink-950/50 dark:to-orange-950/50">
                            <div class="text-xs tracking-wide uppercase text-slate-600 dark:text-slate-400 font-semibold">Wind</div>
                            <div class="text-3xl font-bold text-pink-600 dark:text-pink-300">{{ $weather['current']['wind_speed'] }} <span class="text-base font-medium text-slate-600 dark:text-slate-400">{{ $units === 'imperial' ? 'mph' : 'm/s' }}</span></div>
                        </div>

                        <div class="rounded-2xl border-2 border-cyan-200 dark:border-cyan-700 p-4 bg-gradient-to-br from-cyan-50/70 to-blue-50/70 dark:from-cyan-950/50 dark:to-blue-950/50">
                            <div class="text-xs tracking-wide uppercase text-slate-600 dark:text-slate-400 font-semibold">Condition</div>
                            <div class="text-lg font-semibold leading-snug text-cyan-700 dark:text-cyan-200">{{ $weather['current']['condition_description'] ?: $weather['current']['condition_main'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                    <div class="lg:col-span-2 rounded-2xl border border-line dark:border-d_line p-5 bg-surface/70 dark:bg-d_surface2/60 shadow-soft dark:shadow-softDark">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <h2 class="font-semibold">Hourly trend</h2>
                            <span class="text-xs text-muted dark:text-d_muted">next 24 hours</span>
                        </div>
                        @php($labels = collect($weather['hourly'])->pluck('time_local'))
                        @php($temps = collect($weather['hourly'])->pluck('temp'))
                        <div class="relative h-80">
                            <canvas id="hourlyChartSearch"></canvas>
                        </div>
                        <script>
                            (function () {
                                const canvas = document.getElementById('hourlyChartSearch');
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
        </div>
    </div>
@endsection

