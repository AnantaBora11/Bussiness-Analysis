<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Expert System - Business Analysis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-surface text-primary antialiased font-sans flex flex-col min-h-screen">
    <!-- Loading Screen -->
    <div id="loading-screen" class="fixed inset-0 z-[100] bg-primary flex flex-col items-center justify-center transition-opacity duration-700 ease-out">
        <div class="relative">
             <div class="text-6xl md:text-8xl font-serif font-bold text-white mb-8 tracking-wider animate-pulse">
                PRAL
            </div>
            <!-- Loading Bar -->
            <div class="w-full h-1 bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-accent animate-[loading_1.5s_ease-in-out_infinite] w-1/2"></div>
            </div>
        </div>

        <!-- Mascot Image -->
        <div class="mt-8">
            <img src="{{ asset('image/mascot/mascot.png') }}" alt="Mascot" class="w-48 md:w-64 h-auto opacity-90 animate-pulse">
        </div>
    </div>

    <style>
        @keyframes loading {
            0% { transform: translateX(-100%); }
            50% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
    </style>

    @section('header')
    <header id="navbar" class="fixed w-full z-50 transition-all duration-500 py-6 px-4">
        <div id="navbar-container" class="container mx-auto flex justify-between items-center transition-all duration-500 rounded-full px-6 py-3">
            <a href="{{ url('/') }}#home" class="text-2xl font-serif font-bold text-white transition-colors duration-300">
                PRAL
            </a>
            <nav class="hidden md:flex space-x-8">
                <a href="{{ url('/') }}#features" class="text-white hover:text-accent transition-colors font-medium">Fitur</a>
                <a href="{{ url('/') }}#product-info" class="text-white hover:text-accent transition-colors font-medium">Kapabilitas</a>
                <a href="{{ url('/') }}#about" class="text-white hover:text-accent transition-colors font-medium">Tentang Kami</a>
                <a href="{{ url('/') }}#contact" class="text-white hover:text-accent transition-colors font-medium">Hubungi Kami</a>

            </nav>
            <div class="flex items-center space-x-4">
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:inline">
                        @csrf
                        <button type="submit" class="border md:border-2 border-white/20 hover:bg-white/10 text-white px-4 md:px-6 py-2 rounded-full text-sm font-bold transition-all cursor-pointer">
                            Logout
                        </button>
                    </form>
                @endauth
                @guest
                <a href="{{ url('/analysis') }}" class="bg-accent hover:bg-white hover:text-primary text-primary px-6 py-2 rounded-full text-sm font-bold transition-all shadow-lg">
                    Mulai Analisis
                </a>
                @endguest
                @auth
                <a href="{{ route('admin.dashboard') }}" class="bg-primary hover:bg-white hover:text-primary text-white border border-white/20 px-6 py-2 rounded-full text-sm font-bold transition-all shadow-lg">
                    Dashboard
                </a>
                @endauth
            </div>
        </div>
    </header>

    <script>
        document.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            const container = document.getElementById('navbar-container');

            if (navbar && container) {
                if (window.scrollY > 50) {
                    navbar.classList.remove('py-6');
                    navbar.classList.add('py-2');

                    container.classList.add('bg-primary/90', 'backdrop-blur-md', 'shadow-xl', 'max-w-4xl', 'mx-auto');
                } else {
                    navbar.classList.add('py-6');
                    navbar.classList.remove('py-2');

                    container.classList.remove('bg-primary/90', 'backdrop-blur-md', 'shadow-xl', 'max-w-4xl');
                }
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('grayscale');
                        entry.target.classList.add('grayscale-0');
                    }
                });
            }, {
                threshold: 0.5
            });

            document.querySelectorAll('.scroll-grayscale').forEach((el) => {
                el.classList.add('grayscale');
                observer.observe(el);
            });
        });


    </script>
    @show

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-primary border-t border-accent/20 py-12 text-surface">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Expert System. Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </footer>
    <script>
        // Loading Screen Logic
        window.addEventListener('load', () => {
            const loader = document.getElementById('loading-screen');
            setTimeout(() => {
                loader.classList.add('opacity-0', 'pointer-events-none');

                setTimeout(() => {
                    loader.remove();
                }, 700);
            }, 800);
        });
    </script>
</body>
</html>
