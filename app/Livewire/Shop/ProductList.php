<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class ProductList extends Component
{
    public $products;
    public $categories;
    public $selectedCategory = '';
    public $search = '';

    public function mount()
    {
        $this->categories = Category::all();
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $query = Product::with('category')->where('stock', '>', 0);

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $this->products = $query->get();
    }

    public function filterByCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->loadProducts();
    }

    public function updatedSearch()
    {
        $this->loadProducts();
    }

    public function addToCart($productId)
    {
        $userId = Auth::id();
        
        // Get the product
        $product = Product::find($productId);
        
        // Check if product has stock
        if ($product->stock <= 0) {
            session()->flash('error', 'Product out of stock!');
            return;
        }
        
        // Check if item already in cart
        $cartItem = CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
        
        if ($cartItem) {
            // Check if we have enough stock
            if ($product->stock > $cartItem->quantity) {
                $cartItem->quantity++;
                $cartItem->save();
                
                // Reduce stock
                $product->stock--;
                $product->save();
            } else {
                session()->flash('error', 'Not enough stock available!');
                return;
            }
        } else {
            // Add new item
            CartItem::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => 1
            ]);
            
            // Reduce stock
            $product->stock--;
            $product->save();
        }
        
        session()->flash('message', 'Product added to cart!');
    }

    public function render()
    {
        return view('livewire.shop.product-list')
            ->layout('layouts.app');
    }
}