<div>
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">Products</h1>
            
            <div class="mb-6">
                <input type="text" wire:model.live="search" wire:keyup.debounce.300ms="searchProducts" 
                       placeholder="Search products by name..." 
                       class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-blue-500 dark:focus:border-blue-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400">
            </div>
            
            @if($products->isEmpty())
                <div class="text-center py-12">
                    <p class="text-gray-500 dark:text-gray-400 text-lg">No products available at the moment.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($products as $product)
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm dark:shadow-gray-900/50 hover:shadow-md dark:hover:shadow-gray-900 transition-shadow duration-300">
                        <div class="p-5">
                            <h3 class="font-bold text-lg text-gray-900 dark:text-gray-100 mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">{{ Str::limit($product->description, 100) }}</p>
                            
                            <div class="flex justify-between items-center mb-4">
                                <span class="font-bold text-xl text-blue-600 dark:text-blue-400">${{ number_format($product->price, 2) }}</span>
                                <span class="text-sm font-medium px-2 py-1 rounded {{ $product->stock_quantity <= $product->low_stock_threshold ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' }}">
                                    Stock: {{ $product->stock_quantity }}
                                </span>
                            </div>
                            
                            <button wire:click="addToCart({{ $product->id }})" 
                                    wire:loading.attr="disabled"
                                    class="w-full bg-blue-600 dark:bg-blue-700 hover:bg-blue-700 dark:hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                                    {{ $product->stock_quantity == 0 ? 'disabled' : '' }}>
                                <span wire:loading.remove wire:target="addToCart({{ $product->id }})">
                                    {{ $product->stock_quantity == 0 ? 'Out of Stock' : 'Add to Cart' }}
                                </span>
                                <span wire:loading wire:target="addToCart({{ $product->id }})">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                            
                            @if($product->stock_quantity <= $product->low_stock_threshold && $product->stock_quantity > 0)
                                <p class="text-xs text-red-600 dark:text-red-400 mt-2 text-center">
                                    ⚠️ Low stock alert!
                                </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>