<div class="min-h-screen bg-amber-50 py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-amber-900 mb-8">Checkout</h1>

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if ($cartItems->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-600 text-lg mb-4">Your cart is empty!</p>
                <a href="{{ route('products') }}" class="inline-block bg-amber-900 text-white px-6 py-3 rounded-lg hover:bg-amber-800">
                    Continue Shopping
                </a>
            </div>
        @else
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Order Summary -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-amber-900 mb-6">Order Summary</h2>
                    
                    <div class="space-y-4 mb-6">
                        @foreach ($cartItems as $item)
                            <div class="flex justify-between items-center border-b pb-4">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">{{ $item->product->name }}</h3>
                                    <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-amber-900">${{ number_format($item->product->price * $item->quantity, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t pt-4">
                        <div class="flex justify-between items-center text-xl font-bold text-amber-900">
                            <span>Total:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Form -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-amber-900 mb-6">Shipping Information</h2>
                    
                    <form wire:submit.prevent="placeOrder" class="space-y-4">
                        <!-- Name -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Full Name *</label>
                            <input 
                                type="text" 
                                wire:model="name" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                                placeholder="John Doe"
                            >
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Phone Number *</label>
                            <input 
                                type="text" 
                                wire:model="phone" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                                placeholder="+1 234 567 8900"
                            >
                            @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Address -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Address *</label>
                            <textarea 
                                wire:model="address" 
                                rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                                placeholder="123 Main Street, Apartment 4B"
                            ></textarea>
                            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- City -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">City *</label>
                            <input 
                                type="text" 
                                wire:model="city" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                                placeholder="New York"
                            >
                            @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Postal Code -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Postal Code *</label>
                            <input 
                                type="text" 
                                wire:model="postal_code" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                                placeholder="10001"
                            >
                            @error('postal_code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Payment Method</label>
                            <div class="flex items-center space-x-4">
                                <label class="flex items-center">
                                    <input 
                                        type="radio" 
                                        wire:model="payment_method" 
                                        value="cod" 
                                        class="mr-2"
                                        checked
                                    >
                                    <span class="text-gray-700">Cash on Delivery</span>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="w-full bg-amber-900 text-white py-4 rounded-lg font-semibold hover:bg-amber-800 transition text-lg"
                        >
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>