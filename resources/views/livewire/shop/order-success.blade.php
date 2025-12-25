<div class="min-h-screen bg-amber-50 py-12">
    <div class="max-w-4xl mx-auto px-4">
        
        <!-- Success Message -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8 text-center">
            <div class="mb-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-amber-900 mb-3">Order Placed Successfully!</h1>
                <p class="text-xl text-gray-600 mb-2">Thank you for your order!</p>
                <p class="text-gray-500">Order #{{ $order->id }}</p>
            </div>

            <div class="border-t border-b py-4 my-6">
                <p class="text-gray-700">
                    We've received your order and will start processing it soon. 
                    <br>You will receive a confirmation email shortly.
                </p>
            </div>

            <div class="flex justify-center space-x-4">
                <a href="{{ route('products') }}" class="bg-amber-900 text-white px-8 py-3 rounded-lg hover:bg-amber-800 transition font-semibold">
                    Continue Shopping
                </a>
                <a href="/dashboard" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-300 transition font-semibold">
                    Go to Dashboard
                </a>
            </div>
        </div>

        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-amber-900 mb-6">Order Details</h2>

            <!-- Order Info -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Order Information</h3>
                    <p class="text-gray-600">Order Number: <span class="font-semibold">#{{ $order->id }}</span></p>
                    <p class="text-gray-600">Date: <span class="font-semibold">{{ $order->created_at->format('F d, Y') }}</span></p>
                    <p class="text-gray-600">Status: 
                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Shipping Address</h3>
                    <p class="text-gray-600">{{ $order->shipping_address }}</p>
                    <p class="text-gray-600 mt-2">Payment: <span class="font-semibold">{{ strtoupper($order->payment_method) }}</span></p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="border-t pt-6">
                <h3 class="font-semibold text-gray-700 mb-4">Order Items</h3>
                <div class="space-y-4">
                    @foreach ($order->orderItems as $item)
                        <div class="flex justify-between items-center border-b pb-4">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800">{{ $item->product->name }}</h4>
                                <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-amber-900">${{ number_format($item->quantity * $item->price, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Total -->
                <div class="border-t mt-6 pt-6">
                    <div class="flex justify-between items-center text-2xl font-bold text-amber-900">
                        <span>Total:</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-8 bg-amber-50 p-6 rounded-lg">
                <h3 class="font-semibold text-amber-900 mb-3">📦 What's Next?</h3>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <span class="mr-2">✓</span>
                        <span>Your order is being processed and will be prepared for delivery</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">✓</span>
                        <span>You will receive a confirmation email with tracking details</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">✓</span>
                        <span>Estimated delivery: 3-5 business days</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="mt-8 text-center text-gray-600">
            <p>Need help? Contact us at <a href="mailto:support@coffeetalk.com" class="text-amber-900 hover:underline font-semibold">support@coffeetalk.com</a></p>
        </div>
    </div>
</div>