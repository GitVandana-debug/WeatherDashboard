@extends('layouts.app')

@section('content')
    @php
        $units = (string) env('OPENWEATHER_UNITS', 'metric');
        $unitLabel = $units === 'imperial' ? '°F' : '°C';
        $selectedName = $selectedFavorite?->city_name ?? 'Your selection';
    @endphp

    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-4xl sm:text-5xl font-bold tracking-tight bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-300 dark:via-purple-300 dark:to-pink-300 bg-clip-text text-transparent">📊 Dashboard</h1>
                <p class="mt-2 text-lg text-slate-700 dark:text-slate-300">Current conditions, hourly trend, and a weekly outlook</p>
            </div>
            <a href="{{ route('search') }}" class="inline-flex items-center justify-center rounded-xl px-6 py-3 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-500 text-white font-semibold shadow-lg hover:shadow-xl hover:opacity-95 transition duration-300 transform hover:scale-105">
                🔍 Search city
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <aside class="lg:col-span-1">
            <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 p-6 bg-gradient-to-br from-white/50 via-blue-50/50 to-purple-50/50 dark:from-slate-900/30 dark:via-blue-900/30 dark:to-purple-900/30 shadow-lg dark:shadow-xl backdrop-blur-sm sticky top-24">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h2 class="font-bold text-xl bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent">⭐ Favorites</h2>
                    <a href="{{ route('favorites') }}" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-semibold underline underline-offset-4">Manage</a>
                </div>

                @if($favorites->isEmpty())
                    <p class="text-sm text-slate-700 dark:text-slate-300 mb-4">
                        No favorite cities yet. Start by searching for one!
                    </p>
                    <form method="GET" action="{{ route('search') }}" class="space-y-3">
                        <label class="block text-sm font-semibold bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-300 dark:to-pink-300 bg-clip-text text-transparent">Quick Search</label>
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="e.g. London"
                            class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                        >
                        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-purple-600 to-pink-500 text-white px-4 py-2.5 hover:from-purple-700 hover:to-pink-600 transition font-medium">
                            Search
                        </button>
                    </form>
                @else
                    <div class="space-y-2 mb-4">
                        <label class="block text-sm font-semibold mb-3 lg:hidden bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent">Choose city</label>
                        <select
                            class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-2.5 lg:hidden focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                            onchange="if(this.value) window.location='{{ route('dashboard') }}?favorite_id='+this.value"
                        >
                            @foreach($favorites as $fav)
                                <option value="{{ $fav->id }}" @selected($selectedFavorite && $selectedFavorite->id === $fav->id)>
                                    {{ $fav->city_name }}@if($fav->country) ({{ $fav->country }})@endif
                                </option>
                            @endforeach
                        </select>

                        <div class="hidden lg:block space-y-2">
                            @foreach($favorites as $fav)
                                <a
                                    href="{{ route('dashboard', ['favorite_id' => $fav->id]) }}"
                                    class="block rounded-lg border-2 px-4 py-3 text-sm font-medium transition duration-200 {{ $selectedFavorite && $selectedFavorite->id === $fav->id ? 'border-purple-500 dark:border-purple-400 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-950/40 dark:to-pink-950/40 text-purple-900 dark:text-purple-200' : 'border-purple-200 dark:border-purple-700 hover:border-purple-400 dark:hover:border-purple-500 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 dark:hover:from-blue-900/30 dark:hover:to-purple-900/30' }}"
                                >
                                    {{ $fav->city_name }}
                                    @if($fav->country)
                                        <span class="text-slate-600 dark:text-slate-400 font-normal">({{ $fav->country }})</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('search') }}" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-semibold underline underline-offset-4">
                        + Search another city
                    </a>
                @endif
            </div>
        </aside>

        <section class="lg:col-span-2 space-y-6">
            @if($error)
                <div class="mb-6 rounded-xl border-2 border-red-400/40 bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-950/40 dark:to-orange-950/40 px-5 py-4 text-red-900 dark:text-red-200 font-medium">
                    ⚠️ {{ $error }}
                </div>
            @endif

            @if(!$weather)
                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 p-8 bg-gradient-to-br from-white/60 via-blue-50/60 to-purple-50/60 dark:from-slate-900/40 dark:via-blue-900/40 dark:to-purple-900/40 shadow-lg dark:shadow-xl backdrop-blur-sm text-center">
                    <h2 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent mb-2">👋 Welcome!</h2>
                    <p class="text-slate-700 dark:text-slate-300">
                        Select a favorite city to view current conditions, hourly forecast, and 7-day outlook.
                    </p>
                </div>
            @else
                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 p-8 bg-gradient-to-br from-blue-50/60 via-purple-50/60 to-pink-50/60 dark:from-blue-950/30 dark:via-purple-950/30 dark:to-pink-950/30 shadow-lg dark:shadow-xl backdrop-blur-sm mb-6">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
                        <div>
                            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-300 dark:via-purple-300 dark:to-pink-300 bg-clip-text text-transparent">{{ $selectedName }}</h1>
                            <p class="text-sm text-slate-700 dark:text-slate-300 mt-1">
                                Updated: {{ $weather['current']['time_local'] }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="rounded-xl border-2 border-blue-200/50 dark:border-blue-700/50 p-5 bg-gradient-to-br from-blue-50/70 to-cyan-50/70 dark:from-blue-950/50 dark:to-cyan-950/50 backdrop-blur-sm">
                            <div class="flex items-center gap-3">
                                <div>
                                    <div class="text-xs tracking-wide uppercase font-semibold text-slate-600 dark:text-slate-400">Temperature</div>
                                    <div class="text-4xl font-bold text-slate-900 dark:text-white">{{ $weather['current']['temp'] }}<span class="text-2xl">{{ $unitLabel }}</span></div>
                                </div>
                            </div>
                            <div class="text-sm mt-2 text-slate-700 dark:text-slate-300 font-medium">{{ $weather['current']['condition_main'] }}</div>
                        </div>

                        <div class="rounded-xl border border-slate-200/50 dark:border-slate-700/50 p-5 bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm">
                            <div class="text-xs tracking-wide uppercase font-semibold text-slate-600 dark:text-slate-400">💧 Humidity</div>
                            <div class="text-4xl font-bold text-slate-900 dark:text-white mt-2">{{ $weather['current']['humidity'] }}<span class="text-2xl">%</span></div>
                        </div>

                        <div class="rounded-xl border border-slate-200/50 dark:border-slate-700/50 p-5 bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm">
                            <div class="text-xs tracking-wide uppercase font-semibold text-slate-600 dark:text-slate-400">💨 Wind</div>
                            <div class="text-4xl font-bold text-slate-900 dark:text-white mt-2">{{ $weather['current']['wind_speed'] }} <span class="text-base font-medium text-slate-600 dark:text-slate-400">{{ $units === 'imperial' ? 'mph' : 'm/s' }}</span></div>
                        </div>

                        <div class="rounded-xl border border-slate-200/50 dark:border-slate-700/50 p-5 bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm">
                            <div class="text-xs tracking-wide uppercase font-semibold text-slate-600 dark:text-slate-400">☁️ Condition</div>
                            <div class="text-lg font-bold leading-snug mt-2 text-slate-900 dark:text-white">{{ $weather['current']['condition_description'] ?: $weather['current']['condition_main'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 rounded-2xl border border-slate-200/50 dark:border-slate-800/50 p-6 bg-white/50 dark:bg-slate-900/30 shadow-lg dark:shadow-xl backdrop-blur-sm">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h2 class="font-bold text-xl">📈 Hourly Trend</h2>
                            <span class="text-xs text-slate-600 dark:text-slate-400 font-medium">Next 24 hours</span>
                        </div>
                        @php($labels = collect($weather['hourly'])->pluck('time_local'))
                        @php($temps = collect($weather['hourly'])->pluck('temp'))
                        <div class="relative h-80">
                            <canvas id="hourlyChart"></canvas>
                        </div>
                        <script>
                            (function () {
                                const ctx = document.getElementById('hourlyChart');
                                if (!ctx) return;

                                const labels = @json($labels);
                                const temps = @json($temps);
                                const unitLabel = @json($unitLabel);

                                const isDark = document.documentElement.classList.contains('dark');
                                const grid = isDark ? 'rgba(255,255,255,0.10)' : 'rgba(2,6,23,0.06)';
                                const tick = isDark ? 'rgba(226,232,240,0.70)' : 'rgba(71,85,105,0.80)';

                                const chart = new Chart(ctx, {
                                    type: 'line',
                                    data: {
                                        labels: labels,
                                        datasets: [{
                                            label: 'Temperature (' + unitLabel + ')',
                                            data: temps,
                                            borderColor: 'rgb(79, 70, 229)',
                                            backgroundColor: 'rgba(79, 70, 229, 0.14)',
                                            tension: 0.25,
                                            pointRadius: 3,
                                            pointBackgroundColor: 'rgb(79, 70, 229)',
                                            pointBorderColor: '#fff',
                                            pointBorderWidth: 2,
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: { display: false },
                                        },
                                        scales: {
                                            y: {
                                                grid: { color: grid },
                                                ticks: { color: tick },
                                            },
                                            x: {
                                                grid: { display: false },
                                                ticks: { color: tick },
                                            }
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

                    <div class="rounded-2xl border border-slate-200/50 dark:border-slate-800/50 p-6 bg-gradient-to-br from-indigo-50/50 to-purple-50/50 dark:from-indigo-950/20 dark:to-purple-950/20 shadow-lg dark:shadow-xl backdrop-blur-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-indigo-600 to-cyan-500 text-white flex items-center justify-center font-bold text-lg">✨</div>
                            <h2 class="font-bold text-xl">AI Insight</h2>
                        </div>
                        <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                            {{ $insight ?? 'No insight available.' }}
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/50 dark:border-slate-800/50 p-6 bg-white/50 dark:bg-slate-900/30 shadow-lg dark:shadow-xl backdrop-blur-sm">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <h2 class="font-bold text-xl">📅 7-Day Outlook</h2>
                        <span class="text-xs text-slate-600 dark:text-slate-400 font-medium">Weekly forecast</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-2">
                        @foreach($weather['daily'] as $day)
                            <div class="rounded-xl border border-slate-200/50 dark:border-slate-700/50 p-4 bg-white/70 dark:bg-slate-900/50 text-center hover:shadow-md dark:hover:shadow-lg transition duration-200">
                                <div class="font-bold text-sm text-slate-900 dark:text-white">{{ $day['day_label'] }}</div>
                                <div class="text-xs text-slate-600 dark:text-slate-400 mt-1">{{ $day['date'] }}</div>
                                @if(!empty($day['icon']))
                                    <img class="w-12 h-12 mx-auto mt-3" src="https://openweathermap.org/img/wn/{{ $day['icon'] }}@2x.png" alt="">
                                @endif
                                <div class="mt-3 text-xs text-slate-600 dark:text-slate-400">
                                    <span class="font-semibold text-slate-900 dark:text-white">{{ round($day['min_temp'], 0) }}°</span> / 
                                    <span class="font-bold text-slate-900 dark:text-white">{{ round($day['max_temp'], 0) }}°</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>
@endsection

