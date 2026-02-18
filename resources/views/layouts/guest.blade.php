<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="{{ route('shop.index') }}" 
                    class="relative font-bold text-3xl 
                    bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600
                    bg-clip-text text-transparent
                    transition-all duration-300
                    hover:from-indigo-600 hover:via-purple-600 hover:to-blue-600
                    after:content-[''] after:absolute after:left-0 after:-bottom-1
                    after:h-[2px] after:w-0 
                    after:bg-gradient-to-r after:from-blue-600 after:via-purple-600 after:to-indigo-600
                    after:transition-all after:duration-300
                    hover:after:w-full"
                >
                    <i class="fas fa-shopping-cart "></i>

                    Online Shop
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
