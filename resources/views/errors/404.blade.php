<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - Expert System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#1a4d2e] min-h-screen w-full overflow-hidden flex flex-col items-center justify-center relative font-sans text-white py-10">

    <div class="absolute inset-0 bg-[url('/image/grid-pattern.png')] opacity-10 pointer-events-none"></div>

    <!-- Main Content Container -->
    <div class="relative z-10 text-center flex flex-col items-center w-full max-w-4xl mx-auto px-4">

        <div class="mb-0 relative z-20">
            <h2 class="text-4xl md:text-5xl font-bold mb-3 font-serif text-[#f0f0f0] drop-shadow-lg">
                Halaman Tidak Ditemukan
            </h2>
            <p class="text-lg md:text-xl text-gray-200 max-w-lg mx-auto font-light">
                Maaf, kami kehilangan jejak halaman yang Anda cari.
            </p>
        </div>

        <div class="relative w-full flex justify-center items-end -mt-16 md:-mt-24 pointer-events-none select-none">
            <h1 class="text-[18rem] md:text-[28rem] leading-none font-black text-[#E3DCC2] select-none font-serif tracking-tighter drop-shadow-sm opacity-25">
                404
            </h1>

            <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-[40%] z-20 w-[400px] md:w-[600px]">
                 <img src="{{ asset('image/mascot/error.png') }}"
                      alt="Error Mascot"
                      class="w-full h-auto object-contain drop-shadow-2xl">
            </div>
        </div>

        <div class="mt-32 md:mt-44 relative z-30">
            <a href="{{ url('/') }}" class="inline-block px-10 py-4 bg-accent text-primary font-bold rounded-full hover:bg-white transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 border-2 border-transparent hover:border-accent">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</body>
</html>
