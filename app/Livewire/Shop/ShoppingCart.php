<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class ShoppingCart extends Component
{
    public $cartItems;
    public $total = 0;

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $this->cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();
        
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = $this->cartItems->sum(function($item) {
            return $item->quantity * $item->product->price;
        });
    }

    public function updateQuantity($cartItemId, $action)
    {
        $cartItem = CartItem::with('product')->find($cartItemId);
        $product = $cartItem->product;
        
        if ($action === 'increment') {
            // Check if enough stock
            if ($product->stock > 0) {
                $cartItem->quantity++;
                $product->stock--;
                $product->save();
            } else {
                session()->flash('error', 'Not enough stock available!');
                return;
            }
        } elseif ($action === 'decrement' && $cartItem->quantity > 1) {
            $cartItem->quantity--;
            $product->stock++;
            $product->save();
        }
        
        $cartItem->save();
        $this->loadCart();
        
        session()->flash('message', 'Cart updated!');
    }

    public function removeItem($cartItemId)
    {
        $cartItem = CartItem::with('product')->find($cartItemId);
        
        // Restore stock
        $product = $cartItem->product;
        $product->stock += $cartItem->quantity;
        $product->save();
        
        // Delete cart item
        $cartItem->delete();
        
        $this->loadCart();
        session()->flash('message', 'Item removed and stock restored!');
    }

    public function clearCart()
    {
        // Restore stock for all items
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        
        foreach ($cartItems as $item) {
            $product = $item->product;
            $product->stock += $item->quantity;
            $product->save();
        }
        
        // Clear cart
        CartItem::where('user_id', Auth::id())->delete();
        
        $this->loadCart();
        session()->flash('message', 'Cart cleared and stock restored!');
    }

    public function render()
    {
        return view('livewire.shop.shopping-cart')
            ->layout('layouts.app');
    }
}