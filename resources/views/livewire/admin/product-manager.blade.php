<div class="min-h-screen bg-gradient-to-b from-amber-50 to-orange-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-amber-900">☕ Product Manager</h1>
            <p class="mt-2 text-amber-700">Manage your coffee and pastry products</p>
        </div>

        <!-- Flash Messages -->
        @if (session()->has('message'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg shadow-lg">
                <div class="flex items-center">
                    <span class="text-2xl mr-3">✓</span>
                    <span>{{ session('message') }}</span>
                </div>
            </div>
        @endif

        <!-- Add New Product Form -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-amber-900 mb-6">
                {{ $editMode ? '✏️ Edit Product' : '➕ Add New Product' }}
            </h2>
            
            <form wire:submit.prevent="{{ $editMode ? 'updateProduct' : 'saveProduct' }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Product Name -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Product Name *</label>
                        <input 
                            type="text" 
                            wire:model="name" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                            placeholder="e.g., Espresso Blend"
                        >
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Category *</label>
                        <select 
                            wire:model="category_id" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                        >
                            <option value="">Select category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Price ($) *</label>
                        <input 
                            type="number" 
                            step="0.01" 
                            wire:model="price" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                            placeholder="0.00"
                        >
                        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Stock -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Stock *</label>
                        <input 
                            type="number" 
                            wire:model="stock" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                            placeholder="0"
                        >
                        @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description (Full Width) -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">Description *</label>
                        <textarea 
                            wire:model="description" 
                            rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500"
                            placeholder="Enter product description..."
                        ></textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-4 mt-6">
                    <button 
                        type="submit" 
                        class="bg-gradient-to-r from-amber-600 to-orange-600 text-white px-8 py-3 rounded-lg hover:from-amber-700 hover:to-orange-700 transition-all font-bold shadow-md hover:shadow-lg"
                    >
                        {{ $editMode ? '💾 Update Product' : '➕ Add Product' }}
                    </button>

                    @if($editMode)
                        <button 
                            type="button" 
                            wire:click="cancelEdit"
                            class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-300 transition-all font-semibold"
                        >
                            ✕ Cancel
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Products List -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-amber-900 mb-6">📦 Current Products ({{ $products->count() }})</h2>

            @if($products->count() > 0)
                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-amber-100 border-b-2 border-amber-300">
                                <th class="px-6 py-4 text-left text-sm font-bold text-amber-900 uppercase">ID</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-amber-900 uppercase">Name</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-amber-900 uppercase">Category</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-amber-900 uppercase">Price</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-amber-900 uppercase">Stock</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-amber-900 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($products as $product)
                                <tr class="hover:bg-amber-50 transition-colors">
                                    <td class="px-6 py-4 text-gray-900 font-semibold">{{ $product->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900">{{ $product->name }}</div>
                                        <div class="text-sm text-gray-600">{{ Str::limit($product->description, 50) }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $product->category->name === 'Coffee' ? 'bg-amber-100 text-amber-800' : 'bg-pink-100 text-pink-800' }}">
                                            {{ $product->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-amber-900 font-bold text-lg">${{ number_format($product->price, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $product->stock }} units
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center gap-2">
                                            <button 
                                                wire:click="editProduct({{ $product->id }})"
                                                class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition font-semibold"
                                            >
                                                ✏️ Edit
                                            </button>
                                            <button 
                                                wire:click="deleteProduct({{ $product->id }})"
                                                onclick="return confirm('Are you sure you want to delete this product?')"
                                                class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition font-semibold"
                                            >
                                                🗑️ Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="md:hidden space-y-4">
                    @foreach($products as $product)
                        <div class="bg-amber-50 rounded-lg p-4 shadow">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $product->name }}</h3>
                                    <span class="inline-block mt-1 px-2 py-1 rounded-full text-xs font-semibold {{ $product->category->name === 'Coffee' ? 'bg-amber-100 text-amber-800' : 'bg-pink-100 text-pink-800' }}">
                                        {{ $product->category->name }}
                                    </span>
                                </div>
                                <span class="text-amber-900 font-bold text-lg">${{ number_format($product->price, 2) }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">{{ Str::limit($product->description, 80) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-semibold text-gray-700">Stock: {{ $product->stock }}</span>
                                <div class="flex gap-2">
                                    <button 
                                        wire:click="editProduct({{ $product->id }})"
                                        class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600"
                                    >
                                        ✏️ Edit
                                    </button>
                                    <button 
                                        wire:click="deleteProduct({{ $product->id }})"
                                        onclick="return confirm('Delete this product?')"
                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                    >
                                        🗑️
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <span class="text-6xl mb-4 block">📦</span>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No products yet</h3>
                    <p class="text-gray-600">Add your first product using the form above!</p>
                </div>
            @endif
        </div>

    </div>
</div>