<div class="min-h-screen bg-gradient-to-b from-amber-50 to-orange-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-amber-900">☕ Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="mt-2 text-amber-700">Here's what's brewing in your account</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Orders -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Total Orders</p>
                        <p class="text-4xl font-bold text-amber-900 mt-2">{{ $totalOrders }}</p>
                    </div>
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">📦</span>
                    </div>
                </div>
            </div>

            <!-- Total Spent -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold uppercase">Total Spent</p>
                        <p class="text-4xl font-bold text-amber-900 mt-2">${{ number_format($totalSpent, 2) }}</p>
                    </div>
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">💰</span>
                    </div>
                </div>
            </div>

            <!-- Quick Action -->
            <div class="bg-gradient-to-br from-amber-600 to-orange-600 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="text-white">
                    <p class="text-sm font-semibold uppercase opacity-90">Ready to order?</p>
                    <p class="text-2xl font-bold mt-2 mb-4">Browse our menu</p>
                    <a href="{{ route('products') }}" class="inline-block bg-white text-amber-900 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                        Shop Now →
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-amber-900">Recent Orders</h2>
            </div>

            @if($recentOrders->count() > 0)
                <div class="space-y-4">
                    @foreach($recentOrders as $order)
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Order #{{ $order->id }}</h3>
                                    <p class="text-sm text-gray-600">{{ $order->created_at->format('F d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-amber-900">${{ number_format($order->total, 2) }}</p>
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                        @elseif($order->status === 'completed') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="border-t pt-4">
                                <p class="text-sm text-gray-600 font-semibold mb-2">Items:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($order->orderItems as $item)
                                        <span class="bg-amber-50 text-amber-900 px-3 py-1 rounded-lg text-sm">
                                            {{ $item->quantity }}x {{ $item->product->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <span class="text-6xl mb-4 block">📭</span>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No orders yet</h3>
                    <p class="text-gray-600 mb-6">Start your coffee journey today!</p>
                    <a href="{{ route('products') }}" class="inline-block bg-amber-900 text-white px-8 py-3 rounded-lg hover:bg-amber-800 transition font-semibold">
                        Browse Products
                    </a>
                </div>
            @endif
        </div>

        <!-- Featured Products -->
        <div>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-amber-900">Featured Products</h2>
                <a href="{{ route('products') }}" class="text-amber-700 hover:text-amber-900 font-semibold">
                    View All →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="h-48 bg-gradient-to-br {{ $product->category->name === 'Coffee' ? 'from-amber-200 to-orange-200' : 'from-pink-200 to-rose-200' }} flex items-center justify-center">
                            <span class="text-6xl">
                                @if($product->category->name === 'Coffee')
                                    ☕
                                @else
                                    🥐
                                @endif
                            </span>
                        </div>
                        <div class="p-4">
                            <span class="text-xs font-semibold text-gray-500 uppercase">{{ $product->category->name }}</span>
                            <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $product->name }}</h3>
                            <p class="text-2xl font-bold text-amber-900 mt-2">${{ number_format($product->price, 2) }}</p>
                            <a href="{{ route('products') }}" class="mt-3 block w-full bg-amber-900 text-white py-2 rounded-lg hover:bg-amber-800 transition text-center font-semibold">
                                View Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>