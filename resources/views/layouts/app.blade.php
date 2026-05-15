<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? config('app.name', 'Weather Dashboard') }}</title>

        <script>
            (function () {
                const saved = localStorage.getItem('theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                const mode = saved ? saved : (prefersDark ? 'dark' : 'light');
                if (mode === 'dark') document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
            })();
        </script>

        <script>
            tailwind = {
                config: {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['ui-sans-serif', 'system-ui', 'Segoe UI', 'Inter', 'Arial', 'sans-serif'],
                        },
                        colors: {
                            brand: '#4F46E5',
                            brand2: '#06B6D4',
                        },
                        boxShadow: {
                            soft: '0 10px 30px rgba(2, 6, 23, 0.08)',
                            softDark: '0 10px 30px rgba(0, 0, 0, 0.45)',
                        },
                    },
                },
            }};
        </script>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            * { color-scheme: light dark; }
            html.dark { color-scheme: dark; }
        </style>
    </head>
    <body class="min-h-screen text-slate-900 dark:text-slate-100 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 dark:from-slate-950 dark:via-purple-950 dark:to-slate-950 transition-colors duration-300">
        <div class="fixed inset-0 -z-10 opacity-30 dark:opacity-20 bg-gradient-to-br from-blue-200 via-purple-200 to-pink-200 dark:from-blue-900 dark:via-purple-900 dark:to-pink-900 blur-3xl"></div>
        <header class="sticky top-0 z-20 border-b border-purple-200/60 dark:border-purple-800/60 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md transition-all duration-200 shadow-lg dark:shadow-2xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="font-bold tracking-tight text-lg group">
                    <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-500 bg-clip-text text-transparent group-hover:from-blue-500 group-hover:via-purple-500 group-hover:to-pink-400 transition duration-300 text-2xl">⛅</span>
                    <span class="hidden sm:inline-block text-slate-900 dark:text-slate-50 ml-1 bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Weather</span>
                </a>

                @auth
                    <nav class="flex items-center gap-1 sm:gap-3 text-sm font-medium">
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg transition duration-200 hover:bg-gradient-to-r hover:from-blue-100 hover:to-purple-100 dark:hover:from-blue-900/40 dark:hover:to-purple-900/40 @if(request()->routeIs('dashboard')) bg-gradient-to-r from-blue-100 to-purple-100 dark:from-blue-900/40 dark:to-purple-900/40 text-blue-700 dark:text-blue-300 @endif">
                            📊 Dashboard
                        </a>
                        <a href="{{ route('search') }}" class="px-3 py-2 rounded-lg transition duration-200 hover:bg-gradient-to-r hover:from-purple-100 hover:to-pink-100 dark:hover:from-purple-900/40 dark:hover:to-pink-900/40 @if(request()->routeIs('search')) bg-gradient-to-r from-purple-100 to-pink-100 dark:from-purple-900/40 dark:to-pink-900/40 text-purple-700 dark:text-purple-300 @endif">
                            🔍 Search
                        </a>
                        <a href="{{ route('favorites') }}" class="px-3 py-2 rounded-lg transition duration-200 hover:bg-gradient-to-r hover:from-pink-100 hover:to-blue-100 dark:hover:from-pink-900/40 dark:hover:to-blue-900/40 @if(request()->routeIs('favorites')) bg-gradient-to-r from-pink-100 to-blue-100 dark:from-pink-900/40 dark:to-blue-900/40 text-pink-700 dark:text-pink-300 @endif">
                            ⭐ Favorites
                        </a>

                        <div class="mx-1 h-6 w-px bg-gradient-to-b from-blue-300 via-purple-300 to-pink-300 dark:from-blue-700 dark:via-purple-700 dark:to-pink-700"></div>

                        <button id="theme-toggle" type="button" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-purple-300 dark:border-purple-700 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-slate-900 dark:to-slate-800 hover:from-blue-100 hover:to-purple-100 dark:hover:from-slate-800 dark:hover:to-slate-700 shadow-sm transition duration-200 relative group">
                            <span id="theme-toggle-icon" class="text-lg" aria-hidden="true">☀️</span>
                            <span class="absolute -bottom-8 left-1/2 -translate-x-1/2 bg-gradient-to-r from-blue-900 to-purple-900 dark:from-blue-100 dark:to-purple-100 text-white dark:text-slate-900 text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap pointer-events-none">Toggle theme</span>
                        </button>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-lg transition duration-200 hover:bg-gradient-to-r hover:from-red-100 hover:to-orange-100 dark:hover:from-red-950/40 dark:hover:to-orange-950/40 text-red-600 dark:text-red-400 font-medium">
                                🚪 Logout
                            </button>
                        </form>
                    </nav>
                @else
                    <nav class="flex items-center gap-3 text-sm font-medium">
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg transition duration-200 hover:bg-gradient-to-r hover:from-blue-100 hover:to-purple-100 dark:hover:from-blue-900/40 dark:hover:to-purple-900/40">Login</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-600 via-purple-600 to-pink-500 text-white hover:from-blue-700 hover:via-purple-700 hover:to-pink-600 transition duration-200 shadow-md hover:shadow-lg">Sign Up</a>
                    </nav>
                @endauth
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            @if(session('status'))
                <div class="mb-6 rounded-xl border border-emerald-400/30 bg-emerald-50 dark:bg-emerald-950/30 px-4 py-3 text-emerald-900 dark:text-emerald-200 shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                    ✅ {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-400/30 bg-red-50 dark:bg-red-950/30 px-4 py-3 text-red-900 dark:text-red-200 shadow-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="mt-12 border-t border-purple-200/60 dark:border-purple-800/60 bg-gradient-to-r from-blue-50 via-purple-50 to-pink-50 dark:from-slate-900/50 dark:via-purple-900/50 dark:to-slate-900/50 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center text-sm text-slate-600 dark:text-slate-400">
                <p>⛅ Weather Dashboard • Made with <span class="text-red-500">❤</span> using Laravel & OpenWeatherMap API</p>
            </div>
        </footer>

        <script>
            (function () {
                const btn = document.getElementById('theme-toggle');
                const icon = document.getElementById('theme-toggle-icon');
                if (!btn || !icon) return;

                const updateTheme = () => {
                    const isDark = document.documentElement.classList.contains('dark');
                    icon.textContent = isDark ? '🌙' : '☀️';
                    document.body.style.colorScheme = isDark ? 'dark' : 'light';
                };

                const apply = (mode) => {
                    if (mode === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                    localStorage.setItem('theme', mode);
                    updateTheme();
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { mode } }));
                };

                updateTheme();

                btn.addEventListener('click', () => {
                    const isDark = document.documentElement.classList.contains('dark');
                    apply(isDark ? 'light' : 'dark');
                });
            })();
        </script>
    </body>
</html>

