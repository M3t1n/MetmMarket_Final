<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MetMarket - Taze ve Güvenilir Alışveriş</title>
    
    <!-- Fonts & Tailwind -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans">
    
    <!-- Arka Plan Görseli ve Overlay -->
    <div class="relative min-h-screen bg-cover bg-center flex flex-col justify-between" 
         style="background-image: url('{{ asset('images/welcome-bg.jpg') }}');">
        
        <!-- Karartma Katmanı (Yazıların okunması için) -->
        <div class="absolute inset-0 bg-black/50 z-0"></div>

        <!-- Üst Menü (Navigasyon) -->
        <header class="relative z-10 w-full px-6 py-4 flex justify-between items-center bg-gradient-to-b from-black/60 to-transparent">
            <div class="text-white text-2xl font-bold tracking-wider flex items-center gap-2">
                <span class="text-emerald-400">🍏</span> Met<span class="text-emerald-400">Market</span>
            </div>
            
            <nav class="flex gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-500 transition duration-200 shadow-md">
                            Yönetim Paneli
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-white border border-white/40 rounded-lg hover:bg-white/20 transition duration-200">
                            Giriş Yap
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-gray-900 bg-white rounded-lg hover:bg-emerald-50 transition duration-200 shadow-lg">
                                Kayıt Ol
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        <!-- Ana Karşılama Alanı (Hero Section) -->
        <main class="relative z-10 max-w-4xl mx-auto text-center px-4 my-auto">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 drop-shadow-md">
                Dalından Sofranıza <br>
                <span class="text-emerald-400 bg-black/30 px-4 py-1 rounded-lg inline-block mt-2">En Taze Ürünler</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto drop-shadow">
                MetMarket ile manav alışverişleriniz artık daha hızlı, güvenilir ve taptaze. Sipariş verin, kapınıza getirelim.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('login') }}" class="px-8 py-3 text-base font-bold text-white bg-emerald-600 rounded-xl hover:bg-emerald-500 transition duration-300 shadow-xl transform hover:-translate-y-0.5">
                    Alışverişe Başla 🛒
                </a>
            </div>
        </main>

        <!-- Alt Bilgi (Footer) -->
        <footer class="relative z-10 w-full text-center py-4 text-sm text-gray-400 bg-black/40 backdrop-blur-sm">
            &copy; {{ date('Y') }} MetMarket. Tüm Hakları Saklıdır.
        </footer>

    </div>

</body>
</html>