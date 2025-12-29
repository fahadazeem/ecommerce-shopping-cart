<div>
    <div class="container mx-auto px-4 py-8">
        <a href="{{ route('orders') }}" class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 mb-6">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Orders
        </a>
        
        <div class="bg-white dark:bg-gray-800 shadow-sm dark:shadow-gray-900/50 rounded-lg overflow-hidden">
            <!-- Order Header -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Order #{{ $order->order_number }}</h1>
                        <p class="text-gray-600 dark:text-gray-300">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300',
                                'processing' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300',
                                'shipped' => 'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300',
                                'delivered' => 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300',
                                'cancelled' => 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300',
                            ];
                        @endphp
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $statusColors[$order->status] }}">
                            {{ $order->formatted_status }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-6">
                <!-- Order Items -->
                <div class="lg:col-span-2">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Items</h2>
                    
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($order->items as $item)
                            <div class="p-4 flex items-center">
                                <div class="flex-1">
                                    <h3 class="font-medium text-gray-900 dark:text-gray-100">{{ $item->product_name }}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Quantity: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900 dark:text-gray-100">${{ number_format($item->price, 2) }} each</p>
                                    <p class="text-lg font-bold text-blue-600 dark:text-blue-400">${{ number_format($item->total, 2) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Order Notes -->
                    @if($order->notes)
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Order Notes</h2>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-gray-700 dark:text-gray-300">{{ $order->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Summary</h2>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Subtotal</span>
                                <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Shipping</span>
                                <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($order->shipping, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Tax</span>
                                <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($order->tax, 2) }}</span>
                            </div>
                            
                            <div class="border-t border-gray-200 dark:border-gray-600 pt-3 mt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-semibold text-gray-900 dark:text-gray-100">Total</span>
                                    <span class="text-lg font-bold text-blue-600 dark:text-blue-400">${{ number_format($order->total, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Info -->
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-600">
                            <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Payment Information</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Method: {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Status: 
                                <span class="font-medium {{ $order->payment_status === 'paid' ? 'text-green-600 dark:text-green-400' : 'text-yellow-600 dark:text-yellow-400' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                        </div>
                        
                        <!-- Actions -->
                        <div class="mt-6 space-y-3">
                            <button onclick="window.print()" 
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600">
                                Print Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>