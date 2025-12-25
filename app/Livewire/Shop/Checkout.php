<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Checkout extends Component
{
    public $name;
    public $phone;
    public $address;
    public $city;
    public $postal_code;
    public $payment_method = 'cod';
    public $cartItems = [];
    public $total = 0;

    public function mount()
    {
        // Load cart items
        $this->loadCart();
        
        // Pre-fill with user data
        $this->name = Auth::user()->name;
    }

    public function loadCart()
    {
        $this->cartItems = CartItem::where('user_id', Auth::id())
            ->with('product')
            ->get();
        
        $this->total = $this->cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
    }

    public function placeOrder()
    {
        // Validate
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
        ]);

        // Check if cart is empty
        if ($this->cartItems->isEmpty()) {
            session()->flash('error', 'Your cart is empty!');
            return;
        }

        try {
            DB::beginTransaction();

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $this->total,
                'status' => 'pending',
                'payment_method' => $this->payment_method,
                'shipping_address' => $this->address . ', ' . $this->city . ', ' . $this->postal_code,
            ]);

            // Create order items
            foreach ($this->cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);

                // Reduce stock
                $product = $cartItem->product;
                $product->stock -= $cartItem->quantity;
                $product->save();
            }

            // Clear cart
            CartItem::where('user_id', Auth::id())->delete();

            DB::commit();

            // Redirect to success page
            session()->flash('success', 'Order placed successfully! Order #' . $order->id);
            return redirect()->route('order.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error: ' . $e->getMessage());
            \Log::error('Checkout Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
        }
    }

    public function render()
    {
        return view('livewire.shop.checkout')->layout('layouts.app');
    }
}