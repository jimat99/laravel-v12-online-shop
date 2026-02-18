<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Online Shop</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow p-4">
    <div class="container mx-auto flex justify-between items-center">
        <!-- Left side -->
        <a href="{{ route('shop.index') }}" 
         class="relative font-bold text-lg 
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

        <!-- Right side -->
        <div class="flex items-center gap-2">
            @auth
                <!-- Cart -->
                @php
                    $cartCount = count($cart->items ?? []);
                @endphp

                <a href="{{ route('cart.index') }}" 
                   class="font-semibold text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700">
                   Cart ({{ $cartCount }})
                </a>

                <!-- Orders Button -->
                <a href="{{ route('orders.index') }}" 
                   class="font-semibold text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700">
                   Orders
                </a>

                <p class="text-4xl mb-2">|</p>

                <div class="relative">
                    <!-- Dropdown Button -->
                    <button id="user-menu-button"
                        class="flex items-center gap-1 text-lg font-semibold text-gray-700 focus:outline-none"
                        onclick="document.getElementById('user-dropdown').classList.toggle('hidden')">
                        {{ auth()->user()->name }}
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>


                    <!-- Dropdown Menu -->
                    <div id="user-dropdown"
                         class="hidden absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg py-1 z-50">

                        <!-- Profile -->
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            Profile
                        </a>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); this.closest('form').submit();"
                               class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                Log Out
                            </a>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('register') }}" 
                   class="font-semibold text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700">
                   Register
                </a>

                <a href="{{ route('login') }}" 
                   class="font-semibold text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700">
                   Login
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mx-auto py-8">
    @yield('content')
</div>

</body>
</html>