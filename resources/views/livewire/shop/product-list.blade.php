<div class="bg-gradient-to-b from-amber-50 to-orange-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="py-8">
            <h1 class="text-4xl font-bold text-amber-900">Our Products</h1>
            <p class="mt-2 text-amber-700">Premium coffee and freshly baked pastries</p>
        </div>

        <!-- Flash Message -->
        @if (session()->has('message'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow">
                {{ session('message') }}
            </div>
        @endif

        <!-- Filters -->
        <div class="mb-8 flex flex-col md:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <input 
                    type="text" 
                    wire:model.live="search" 
                    placeholder="Search products..."
                    class="w-full px-4 py-3 border-2 border-amber-200 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-white"
                >
            </div>

            <!-- Category Filter -->
            <div class="flex gap-2">
                <button 
                    wire:click="filterByCategory('')"
                    class="px-6 py-3 rounded-lg font-semibold transition-all {{ $selectedCategory === '' ? 'bg-amber-600 text-white shadow-lg' : 'bg-white text-amber-800 hover:bg-amber-100' }}"
                >
                    All
                </button>
                @foreach($categories as $category)
                    <button 
                        wire:click="filterByCategory({{ $category->id }})"
                        class="px-6 py-3 rounded-lg font-semibold transition-all {{ $selectedCategory == $category->id ? 'bg-amber-600 text-white shadow-lg' : 'bg-white text-amber-800 hover:bg-amber-100' }}"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 pb-12">
            @forelse($products as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    <!-- Product Image Placeholder -->
                    <div class="h-56 bg-gradient-to-br {{ $product->category->name === 'Coffee' ? 'from-amber-200 via-orange-200 to-yellow-100' : 'from-pink-200 via-rose-200 to-orange-100' }} flex items-center justify-center">
                        <span class="text-7xl drop-shadow-lg">
                            @if($product->category->name === 'Coffee')
                                ☕
                            @else
                                🥐
                            @endif
                        </span>
                    </div>

                    <!-- Product Info -->
                    <div class="p-6">
                        <!-- Category Badge -->
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full mb-3 shadow-sm
                            {{ $product->category->name === 'Coffee' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-pink-100 text-pink-800 border border-pink-300' }}">
                            {{ $product->category->name }}
                        </span>

                        <!-- Product Name -->
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            {{ $product->name }}
                        </h3>

                        <!-- Description -->
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                            {{ $product->description ?? 'Delicious and freshly made!' }}
                        </p>

                        <!-- Price and Stock -->
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-3xl font-bold text-amber-900">
                                ${{ number_format($product->price, 2) }}
                            </span>
                            <span class="text-sm text-amber-700 bg-amber-50 px-3 py-1 rounded-full">
                                {{ $product->stock }} in stock
                            </span>
                        </div>

                        <!-- Add to Cart Button -->
                        <button 
                            wire:click="addToCart({{ $product->id }})"
                            class="w-full bg-gradient-to-r from-amber-600 to-orange-600 text-white py-3 px-4 rounded-lg hover:from-amber-700 hover:to-orange-700 transition-all duration-200 font-bold shadow-md hover:shadow-lg transform hover:scale-105"
                        >
                            🛒 Add to Cart
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-xl shadow-lg">
                    <span class="text-6xl mb-4 block">😔</span>
                    <p class="text-xl text-gray-500">No products found</p>
                    <p class="text-gray-400 mt-2">Try adjusting your filters</p>
                </div>
            @endforelse
        </div>
    </div>
</div>