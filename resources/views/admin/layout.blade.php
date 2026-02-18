<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-5">
            {{-- <h2 class="text-xl font-bold mb-6">Admin Panel</h2> --}}

            <a href="{{ route('admin.dashboard') }}" 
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
                
                Online Shop Admin
            </a>

            <nav class="space-y-2 mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                    Categories
                </a>

                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                    Products
                </a>

                <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                    Orders
                </a>
            </nav>
        </aside>

        <!-- Main content area -->
        <div class="flex-1 flex flex-col">

            <!-- Header with Logout -->
            <header class="flex justify-end items-center bg-white shadow p-4">
                <a href="{{ route('profile.edit') }}" class="bg-blue-500 text-white mr-1 px-4 py-2 rounded hover:bg-blue-600">Profile</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-8">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
