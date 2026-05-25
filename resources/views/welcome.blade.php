<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Booking System') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased bg-white text-gray-900 selection:bg-gray-100 selection:text-gray-900">
    <div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">
        
        <!-- Elegant Subtle Background Gradients -->
        <div class="absolute inset-0 z-0 pointer-events-none flex justify-center items-center overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-[40vw] h-[40vw] rounded-full bg-indigo-50/60 blur-3xl opacity-80 mix-blend-multiply"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-blue-50/60 blur-3xl opacity-80 mix-blend-multiply"></div>
            <div class="absolute top-[20%] right-[10%] w-[30vw] h-[30vw] rounded-full bg-purple-50/50 blur-3xl opacity-60 mix-blend-multiply"></div>
        </div>

        <!-- Navigation / Header -->
        <div class="absolute top-0 w-full px-8 py-8 flex justify-between items-center z-10 max-w-7xl mx-auto">
            <div class="text-2xl font-black tracking-widest uppercase text-gray-900 flex items-center gap-2">
                NLG<span class="text-indigo-600">.</span>
            </div>
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Log in</a>
                    @endauth
                @endif
            </div>
        </div>

        <!-- Main Content -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center flex flex-col items-center">
            
            <div class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium text-indigo-600 bg-indigo-50 mb-8 ring-1 ring-inset ring-indigo-600/10">
                Sistem Booking Internal Perusahaan
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-gray-900 mb-6 leading-[1.1]">
                Meeting Room & <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-900 via-gray-700 to-gray-500">Vehicle Booking.</span>
            </h1>
            
            <p class="mt-4 text-lg md:text-xl text-gray-500 max-w-2xl mx-auto font-light leading-relaxed mb-12">
                Pesan ruang rapat dan kendaraan operasional dengan mudah, cepat, dan terpusat. Dirancang dengan keanggunan untuk mendukung efisiensi kerja Anda.
            </p>
            
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-medium text-white bg-gray-900 rounded-full shadow-lg shadow-gray-900/20 hover:bg-gray-800 hover:shadow-gray-900/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all hover:-translate-y-0.5 duration-200">
                        Masuk ke Dashboard
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-medium text-white bg-gray-900 rounded-full shadow-lg shadow-gray-900/20 hover:bg-gray-800 hover:shadow-gray-900/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all hover:-translate-y-0.5 duration-200">
                        Log in to Continue
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @endauth
            </div>
        </div>
        
        <!-- Footer / Subtle Detail -->
        <div class="absolute bottom-8 text-xs text-gray-400 z-10 font-light tracking-wider uppercase letter-spacing-2">
            Internal Corporate Use Only &copy; {{ date('Y') }}
        </div>
    </div>
</body>
</html>
