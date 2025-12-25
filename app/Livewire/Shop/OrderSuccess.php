<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderSuccess extends Component
{
    public $order;

    public function mount($orderId)
    {
        // Load the order
        $this->order = Order::with('orderItems.product')
            ->where('id', $orderId)
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.shop.order-success')->layout('layouts.app');
    }
}