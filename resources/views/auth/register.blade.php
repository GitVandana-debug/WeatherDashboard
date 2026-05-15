@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center min-h-[60vh]">
            <div class="hidden lg:flex flex-col justify-center space-y-6 order-2">
                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 overflow-hidden shadow-xl dark:shadow-2xl bg-gradient-to-br from-cyan-100/50 via-blue-100/50 to-indigo-100/50 dark:from-cyan-900/30 dark:via-blue-900/30 dark:to-indigo-900/30 backdrop-blur-sm p-8">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">💾</div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-lg">Save Your Favorites</h3>
                            <p class="text-slate-700 dark:text-slate-300 text-sm mt-1">Create an account to keep a personal list of cities and jump between forecasts instantly</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 overflow-hidden shadow-xl dark:shadow-2xl bg-gradient-to-br from-purple-100/50 via-pink-100/50 to-indigo-100/50 dark:from-purple-900/30 dark:via-pink-900/30 dark:to-indigo-900/30 backdrop-blur-sm p-8">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">⚡</div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-lg">Fast & Secure</h3>
                            <p class="text-slate-700 dark:text-slate-300 text-sm mt-1">Your data is encrypted and secure. We never share your information with third parties</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 overflow-hidden shadow-xl dark:shadow-2xl bg-gradient-to-br from-rose-100/50 via-orange-100/50 to-yellow-100/50 dark:from-rose-900/30 dark:via-orange-900/30 dark:to-yellow-900/30 backdrop-blur-sm p-8">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">📱</div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-lg">Responsive Design</h3>
                            <p class="text-slate-700 dark:text-slate-300 text-sm mt-1">Works perfectly on desktop, tablet, and mobile devices. Check weather anywhere, anytime</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border-2 border-purple-200/50 dark:border-purple-700/50 p-8 sm:p-12 bg-gradient-to-br from-white/80 via-pink-50/80 to-purple-50/80 dark:from-slate-900/60 dark:via-pink-900/40 dark:to-purple-900/40 shadow-2xl dark:shadow-2xl backdrop-blur-sm order-1">
                <div class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 bg-gradient-to-r from-cyan-100 to-blue-100 dark:from-cyan-950/50 dark:to-blue-950/50 border border-cyan-300/50 dark:border-cyan-700/50 text-sm">
                    <span class="inline-block h-2 w-2 rounded-full bg-gradient-to-r from-cyan-600 to-blue-600 dark:from-cyan-400 dark:to-blue-400 animate-pulse"></span>
                    <span class="bg-gradient-to-r from-cyan-700 to-blue-700 dark:from-cyan-300 dark:to-blue-300 bg-clip-text text-transparent font-medium">Get started</span>
                </div>
                
                <h1 class="mt-6 text-4xl font-bold tracking-tight bg-gradient-to-r from-cyan-600 via-blue-600 to-purple-600 dark:from-cyan-300 dark:via-blue-300 dark:to-purple-300 bg-clip-text text-transparent">Create Account</h1>
                <p class="mt-3 text-lg text-slate-700 dark:text-slate-300">
                    Join thousands of weather enthusiasts
                </p>

                <form method="POST" action="{{ route('register.post') }}" class="mt-8 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold mb-2 bg-gradient-to-r from-blue-700 to-purple-700 dark:from-blue-300 dark:to-purple-300 bg-clip-text text-transparent" for="name">👤 Full Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120"
                            placeholder="John Doe"
                            class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-3 text-slate-900 dark:text-white placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2 bg-gradient-to-r from-purple-700 to-pink-700 dark:from-purple-300 dark:to-pink-300 bg-clip-text text-transparent" for="email">📧 Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255"
                            placeholder="you@example.com"
                            class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-3 text-slate-900 dark:text-white placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2 bg-gradient-to-r from-pink-700 to-orange-700 dark:from-pink-300 dark:to-orange-300 bg-clip-text text-transparent" for="password">🔐 Password</label>
                            <input id="password" name="password" type="password" required minlength="8"
                                placeholder="Min 8 characters"
                                class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-3 text-slate-900 dark:text-white placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-2 bg-gradient-to-r from-orange-700 to-red-700 dark:from-orange-300 dark:to-red-300 bg-clip-text text-transparent" for="password_confirmation">✓ Confirm</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                                placeholder="Repeat password"
                                class="w-full rounded-lg border-2 border-purple-200 dark:border-purple-700 bg-white/50 dark:bg-slate-900/50 px-4 py-3 text-slate-900 dark:text-white placeholder-slate-500 dark:placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                            >
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-6 rounded-lg bg-gradient-to-r from-cyan-600 via-blue-600 to-purple-600 text-white font-semibold px-4 py-3 hover:from-cyan-700 hover:via-blue-700 hover:to-purple-700 transition duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                        🎉 Create My Account
                    </button>

                    <div class="text-sm text-center">
                        <span class="text-slate-600 dark:text-slate-400">Already have an account?</span>
                        <a href="{{ route('login') }}" class="ml-2 bg-gradient-to-r from-cyan-600 to-blue-600 dark:from-cyan-400 dark:to-blue-400 bg-clip-text text-transparent font-semibold hover:underline">
                            Sign in →
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

