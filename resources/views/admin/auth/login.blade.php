<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pral Admin Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="h-full">
    <div class="flex min-h-full">
        <!-- Left Side: Branding -->
        <div class="relative flex-1 hidden w-0 lg:block bg-primary">
            <div class="absolute inset-0 z-0 opacity-20">
                 <!-- Decorative Pattern -->
                 <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                     <path d="M0 100 C 20 0 50 0 100 100 Z" fill="#fff" />
                     <path d="M0 100 C 50 20 80 50 100 0 V 100 Z" fill="#fff" fill-opacity="0.3" />
                 </svg>
            </div>
            <div class="relative z-10 flex flex-col items-center justify-center p-12 h-full text-white">
                <h1 class="text-6xl font-serif font-bold mb-6 tracking-wide">PRAL</h1>
                <p class="text-xl font-light text-accent/80 text-center max-w-md">Sistem Pakar Analisis Bisnis berbasis Certainty Factor.</p>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="flex flex-col justify-center flex-1 px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-surface">
            <div class="w-full max-w-sm mx-auto lg:w-96">
                <div class="text-center lg:text-left">
                    <h2 class="mt-6 text-3xl font-serif font-bold tracking-tight text-primary">Admin Login</h2>
                    <p class="mt-2 text-sm text-primary/60">
                        Silakan masuk untuk mengelola sistem.
                    </p>
                </div>

                <div class="mt-8">
                    <div class="mt-6">
                        <form action="{{ url('/admin') }}" method="POST" class="space-y-6">
                            @csrf
                            @if ($errors->any())
                                <div class="rounded-lg bg-red-50 p-4 border border-red-200">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-red-800">{{ $errors->first() }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div>
                                <label for="email" class="block text-sm font-medium text-primary/80">Email Address</label>
                                <div class="mt-1">
                                    <input id="email" name="email" type="email" autocomplete="email" required 
                                        class="block w-full px-4 py-3 rounded-lg border-primary/20 bg-white/50 text-primary placeholder-primary/40 focus:border-primary focus:ring-primary focus:ring-opacity-50 transition-colors shadow-sm sm:text-sm">
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label for="password" class="block text-sm font-medium text-primary/80">Password</label>
                                <div class="mt-1">
                                    <input id="password" name="password" type="password" autocomplete="current-password" required 
                                        class="block w-full px-4 py-3 rounded-lg border-primary/20 bg-white/50 text-primary placeholder-primary/40 focus:border-primary focus:ring-primary focus:ring-opacity-50 transition-colors shadow-sm sm:text-sm">
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <input id="remember-me" name="remember-me" type="checkbox" 
                                        class="h-4 w-4 rounded border-primary/30 text-primary focus:ring-primary">
                                    <label for="remember-me" class="ml-2 block text-sm text-primary/70">Ingat Saya</label>
                                </div>

                                <div class="text-sm">
                                    <a href="#" class="font-medium text-primary hover:text-secondary transition-colors">Lupa Password?</a>
                                </div>
                            </div>

                            <div>
                                <button type="submit" 
                                    class="flex w-full justify-center rounded-full bg-primary px-4 py-3 text-sm font-bold text-white shadow-lg hover:bg-secondary hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                    Masuk
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-10 text-center">
                        <p class="text-sm text-primary/50">
                            &larr; <a href="{{ url('/') }}" class="font-medium text-primary hover:text-secondary transition-colors">Kembali ke Beranda</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
