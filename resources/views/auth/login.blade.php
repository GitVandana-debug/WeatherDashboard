@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center min-h-[60vh]">
            <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 p-8 sm:p-12 bg-gradient-to-br from-white/80 via-blue-50/80 to-purple-50/80 dark:from-slate-900/60 dark:via-blue-900/40 dark:to-purple-900/40 shadow-2xl dark:shadow-2xl backdrop-blur-sm">
                <div class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 bg-gradient-to-r from-blue-100 to-purple-100 dark:from-blue-950/50 dark:to-purple-950/50 border border-blue-300/50 dark:border-blue-700/50 text-sm">
                    <span class="inline-block h-2 w-2 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-400 animate-pulse"></span>
                    <span class="bg-gradient-to-r from-blue-700 to-purple-700 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent font-medium">Welcome back</span>
                </div>
                
                <h1 class="mt-6 text-4xl font-bold tracking-tight bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 dark:from-blue-300 dark:via-purple-300 dark:to-pink-300 bg-clip-text text-transparent">Sign in</h1>
                <p class="mt-3 text-lg text-slate-700 dark:text-slate-300">
                    Access your weather and manage favorite cities
                </p>

                <form method="POST" action="{{ route('login.post') }}" class="mt-8 space-y-4">
                    @csrf

                    <div class="group">
                        <label class="block text-sm font-semibold mb-2 bg-gradient-to-r from-blue-700 to-purple-700 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent" for="email">📧 Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                            placeholder="you@example.com"
                            class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-3 text-slate-900 dark:text-white placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        >
                    </div>

                    <div class="group">
                        <label class="block text-sm font-semibold mb-2 bg-gradient-to-r from-purple-700 to-pink-700 dark:from-purple-300 dark:to-pink-300 bg-clip-text text-transparent" for="password">🔐 Password</label>
                        <input id="password" name="password" type="password" required
                            placeholder="Enter your password"
                            class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-3 text-slate-900 dark:text-white placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        >
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-2">
                        <label class="flex items-center gap-2 text-sm cursor-pointer group">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-purple-300 dark:border-purple-600 accent-purple-600 dark:accent-purple-400 cursor-pointer">
                            <span class="text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full mt-6 rounded-lg bg-gradient-to-r from-blue-600 via-purple-600 to-pink-500 text-white font-semibold px-4 py-3 hover:from-blue-700 hover:via-purple-700 hover:to-pink-600 transition duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                        🚀 Sign In
                    </button>
                </form>

                <div class="mt-6 text-center text-sm">
                    <span class="text-slate-600 dark:text-slate-400">Don't have an account?</span>
                    <a href="{{ route('register') }}" class="ml-2 bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-400 dark:to-pink-400 bg-clip-text text-transparent font-semibold hover:underline">
                        Create one now →
                    </a>
                </div>
            </div>

            <div class="hidden lg:flex flex-col justify-center space-y-6">
                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 overflow-hidden shadow-xl dark:shadow-2xl bg-gradient-to-br from-blue-100/50 via-purple-100/50 to-pink-100/50 dark:from-blue-900/30 dark:via-purple-900/30 dark:to-pink-900/30 backdrop-blur-sm p-8">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">📍</div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-lg">Multiple Locations</h3>
                            <p class="text-slate-700 dark:text-slate-300 text-sm mt-1">Save your favorite cities and switch between forecasts instantly</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 overflow-hidden shadow-xl dark:shadow-2xl bg-gradient-to-br from-purple-100/50 via-pink-100/50 to-blue-100/50 dark:from-purple-900/30 dark:via-pink-900/30 dark:to-blue-900/30 backdrop-blur-sm p-8">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">📊</div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-lg">Detailed Forecasts</h3>
                            <p class="text-slate-700 dark:text-slate-300 text-sm mt-1">Get hourly trends and 7-day outlooks with temperature, humidity, and wind data</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 overflow-hidden shadow-xl dark:shadow-2xl bg-gradient-to-br from-pink-100/50 via-blue-100/50 to-purple-100/50 dark:from-pink-900/30 dark:via-blue-900/30 dark:to-purple-900/30 backdrop-blur-sm p-8">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">🌍</div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-lg">Real-time Data</h3>
                            <p class="text-slate-700 dark:text-slate-300 text-sm mt-1">Powered by OpenWeatherMap with up-to-the-minute weather updates</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

