<div class="bg-gradient-to-b from-amber-50 to-orange-50 min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-amber-900">🛒 Shopping Cart</h1>
            <p class="mt-2 text-amber-700">Review your items before checkout</p>
        </div>

        <!-- Flash Message -->
        @if (session()->has('message'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg shadow">
                {{ session('message') }}
            </div>
        @endif

        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                            <div class="flex items-center gap-6">
                                
                                <!-- Product Image -->
                                <div class="w-24 h-24 bg-gradient-to-br {{ $item->product->category->name === 'Coffee' ? 'from-amber-200 to-orange-200' : 'from-pink-200 to-rose-200' }} rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-4xl">
                                        @if($item->product->category->name === 'Coffee')
                                            ☕
                                        @else
                                            🥐
                                        @endif
                                    </span>
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900">{{ $item->product->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $item->product->category->name }}</p>
                                    <p class="text-lg font-bold text-amber-900 mt-2">${{ number_format($item->product->price, 2) }}</p>
                                </div>

                                <!-- Quantity Controls -->
                                <div class="flex items-center gap-3">
                                    <button 
                                        wire:click="updateQuantity({{ $item->id }}, 'decrement')"
                                        class="w-10 h-10 bg-amber-100 hover:bg-amber-200 text-amber-800 rounded-lg font-bold transition-colors"
                                    >
                                        −
                                    </button>
                                    
                                    <span class="text-xl font-bold text-gray-900 w-12 text-center">
                                        {{ $item->quantity }}
                                    </span>
                                    
                                    <button 
                                        wire:click="updateQuantity({{ $item->id }}, 'increment')"
                                        class="w-10 h-10 bg-amber-100 hover:bg-amber-200 text-amber-800 rounded-lg font-bold transition-colors"
                                    >
                                        +
                                    </button>
                                </div>

                                <!-- Subtotal & Remove -->
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-amber-900">
                                        ${{ number_format($item->quantity * $item->product->price, 2) }}
                                    </p>
                                    <button 
                                        wire:click="removeItem({{ $item->id }})"
                                        onclick="return confirm('Remove this item?')"
                                        class="mt-2 text-red-600 hover:text-red-800 text-sm font-semibold"
                                    >
                                        🗑️ Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-8">
                        <h2 class="text-2xl font-bold text-amber-900 mb-6">Order Summary</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-700">
                                <span>Items ({{ $cartItems->count() }})</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>Shipping</span>
                                <span class="text-green-600">FREE</span>
                            </div>
                            <div class="border-t-2 border-amber-200 pt-3 mt-3">
                                <div class="flex justify-between text-xl font-bold text-amber-900">
                                    <span>Total</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('checkout') }}" class="block w-full bg-gradient-to-r from-amber-600 to-orange-600 text-white py-4 px-6 rounded-lg hover:from-amber-700 hover:to-orange-700 transition-all font-bold text-lg shadow-md hover:shadow-lg transform hover:scale-105 mb-3 text-center">
                            Proceed to Checkout
                        </a>

                        <button 
                            wire:click="clearCart"
                            onclick="return confirm('Clear entire cart?')"
                            class="w-full bg-gray-200 text-gray-700 py-3 px-6 rounded-lg hover:bg-gray-300 transition-colors font-semibold"
                        >
                            Clear Cart
                        </button>

                        <a href="/products" class="block text-center mt-4 text-amber-700 hover:text-amber-900 font-semibold">
                            ← Continue Shopping
                        </a>
                    </div>
                </div>
            </div>

        @else
            <!-- Empty Cart -->
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <span class="text-8xl mb-4 block">🛒</span>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
                <p class="text-gray-600 mb-8">Add some delicious items to get started!</p>
                <a href="/products" class="inline-block bg-gradient-to-r from-amber-600 to-orange-600 text-white py-3 px-8 rounded-lg hover:from-amber-700 hover:to-orange-700 transition-all font-bold shadow-md hover:shadow-lg">
                    Browse Products
                </a>
            </div>
        @endif
    </div>
</div>