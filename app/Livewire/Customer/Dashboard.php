<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $recentOrders;
    public $totalOrders;
    public $totalSpent;
    public $featuredProducts;

    public function mount()
    {
        // Get user's recent orders
        $this->recentOrders = Order::where('user_id', Auth::id())
            ->with('orderItems.product')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Get statistics
        $this->totalOrders = Order::where('user_id', Auth::id())->count();
        $this->totalSpent = Order::where('user_id', Auth::id())->sum('total');

        // Get featured products (latest 4)
        $this->featuredProducts = Product::with('category')
            ->latest()
            ->take(4)
            ->get();
    }

    public function render()
    {
        return view('livewire.customer.dashboard')->layout('layouts.app');
    }
}