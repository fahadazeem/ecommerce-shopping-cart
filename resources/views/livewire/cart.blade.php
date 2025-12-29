<div>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Shopping Cart</h1>
            @if($cartItems->isNotEmpty())
                <button wire:click="clearCart" 
                        wire:confirm="Are you sure you want to clear your cart?"
                        class="px-4 py-2 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition-colors duration-200">
                    Clear Cart
                </button>
            @endif
        </div>
        
        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg">
                {{ session('message') }}
            </div>
        @endif
        
        @if($cartItems->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-gray-100">Your cart is empty</h3>
                <p class="mt-1 text-gray-500 dark:text-gray-400">Start adding some products to your cart!</p>
                <div class="mt-6">
                    <a href="{{ route('products') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-700 border border-transparent rounded-lg font-medium text-white hover:bg-blue-700 dark:hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-blue-600">
                        Browse Products
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Cart Items ({{ $cartItems->sum('quantity') }})</h2>
                        </div>
                        
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($cartItems as $item)
                            <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                <div class="flex-1">
                                    <h3 class="font-medium text-gray-900 dark:text-gray-100">{{ $item->product->name }}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ Str::limit($item->product->description, 80) }}</p>
                                    <p class="text-lg font-semibold text-blue-600 dark:text-blue-400 mt-2">${{ number_format($item->product->price, 2) }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        Stock: <span class="{{ $item->product->stock_quantity <= $item->product->low_stock_threshold ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">
                                            {{ $item->product->stock_quantity }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg">
                                        <button wire:click="decrementQuantity({{ $item->id }})" 
                                                class="px-3 py-1 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 {{ $item->quantity <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}">
                                            −
                                        </button>
                                        <span class="px-4 py-1 text-gray-900 dark:text-gray-100">{{ $item->quantity }}</span>
                                        <button wire:click="incrementQuantity({{ $item->id }})" 
                                                class="px-3 py-1 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 {{ $item->product->stock_quantity <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                                            +
                                        </button>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900 dark:text-gray-100">
                                            ${{ number_format($item->quantity * $item->product->price, 2) }}
                                        </p>
                                    </div>
                                    
                                    <button wire:click="removeItem({{ $item->id }})" 
                                            class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors duration-200"
                                            title="Remove item">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm dark:shadow-gray-900/50 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Summary</h2>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                                <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Tax ({{ $taxRate * 100 }}%)</span>
                                <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($tax, 2) }}</span>
                            </div>
                            
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-3 mt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-semibold text-gray-900 dark:text-gray-100">Total</span>
                                    <span class="text-lg font-bold text-blue-600 dark:text-blue-400">${{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <button wire:click="checkout" 
                                class="w-full mt-6 px-6 py-3 bg-blue-600 dark:bg-blue-700 text-white font-medium rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            Proceed to Checkout
                        </button>
                        
                        <div class="mt-4 text-center">
                            <a href="{{ route('products') }}" 
                               class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                                ← Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>