<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Fun Day') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>

<body class="antialiased bg-slate-950 text-white selection:bg-indigo-500 selection:text-white">
    <div class="relative min-h-screen flex flex-col justify-center items-center overflow-hidden">

        <!-- Subtle Background Glow -->
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-indigo-500/20 rounded-full blur-[100px] -z-10">
        </div>

        <!-- Navbar (Minimal) -->
        <nav class="absolute top-0 left-0 w-full p-6 flex justify-between items-center z-20">
            <div class="text-xl font-bold tracking-tight">Fun Day '26</div>
            <div>
                @auth
                    <a href="{{ url('/hoodies/dashboard') }}"
                        class="text-sm font-medium hover:text-indigo-400 transition-colors">Dashboard &rarr;</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium hover:text-indigo-400 transition-colors">Staff
                        Login &rarr;</a>
                @endauth
            </div>
        </nav>

        <!-- Main Content -->
        <main class="text-center px-4 max-w-3xl mx-auto z-10">
            <h1
                class="text-5xl md:text-7xl font-bold tracking-tighter mb-6 bg-gradient-to-b from-white to-slate-400 text-transparent bg-clip-text">
                Make it Count.
            </h1>
            <p class="text-lg md:text-xl text-slate-400 mb-10 font-light max-w-xl mx-auto leading-relaxed">
                The streamlined platform for Fun Day logistics. <br class="hidden md:block"> Inventory, Orders, and
                Deliveries in one place.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                @auth
                    <a href="{{ route('hoodies.dashboard') }}"
                        class="px-8 py-3 rounded-full bg-white text-slate-950 font-bold hover:bg-slate-200 transition-colors min-w-[160px]">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-8 py-3 rounded-full bg-white text-slate-950 font-bold hover:bg-slate-200 transition-colors min-w-[160px]">
                        Log In
                    </a>
                @endauth
            </div>
        </main>

        <footer class="absolute bottom-6 w-full text-center text-xs text-slate-600">
            &copy; {{ date('Y') }} Fun Day Management System.
        </footer>

    </div>
</body>

</html>
