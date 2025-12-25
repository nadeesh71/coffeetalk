<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeTalk Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo/Brand -->
                <div class="flex items-center">
                    <a href="/dashboard" class="text-xl font-bold text-gray-800">
                        ☕ CoffeeTalk
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="flex items-center space-x-6">
                    <!-- If Admin -->
                  @if(Auth::user()->email === 'admin@coffeetalk.com')
                        <a href="/dashboard" class="text-gray-700 hover:text-gray-900 {{ request()->is('dashboard') ? 'font-semibold text-blue-600' : '' }}">
                            Dashboard
                        </a>
                        <a href="/admin/products" class="text-gray-700 hover:text-gray-900 {{ request()->is('admin/*') ? 'font-semibold text-blue-600' : '' }}">
                            Manage Products
                        </a>
                    @else
                        <!-- If Customer -->
                        <a href="/dashboard" class="text-gray-700 hover:text-gray-900">
                            Home
                        </a>
                        <a href="/products" class="text-gray-700 hover:text-gray-900">
                            Products
                        </a>
                        <a href="/cart" class="text-gray-700 hover:text-gray-900">
                            🛒 Cart
                        </a>
                    @endif

                    <!-- User Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center text-gray-700 hover:text-gray-900 focus:outline-none">
                            <span class="mr-1">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg hidden group-hover:block">
                            <a href="/user/profile" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                Profile
                            </a>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>