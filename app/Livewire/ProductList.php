<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\CartItem;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;

class ProductList extends Component
{
    public $products;
    public $search = '';
    
    #[Layout('layouts.app')]
    public function mount()
    {
        $this->products = Product::where('stock_quantity', '>', 0)->get();
    }
    
    public function addToCart($productId)
    {
        // Check if product already in cart
        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();
            
        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
                'quantity' => 1
            ]);
        }
        
        // Decrease product stock
        $product = Product::find($productId);
        $product->decrement('stock_quantity');
        
        // Check for low stock
        if ($product->isLowStock()) {
            \App\Jobs\LowStockAlerts::dispatch($product);
        }
        
        $this->dispatch('cart-updated');
        $this->mount(); // Refresh product list to update stock display
    }
    
    public function updatedSearch()
    {
        $this->searchProducts();
    }
    
    public function searchProducts()
    {
        if (empty($this->search)) {
            $this->products = Product::where('stock_quantity', '>', 0)->get();
        } else {
            $this->products = Product::where('name', 'like', '%' . $this->search . '%')
                ->where('stock_quantity', '>', 0)
                ->get();
        }
    }
    
    #[On('cart-updated')]
    public function refreshProducts()
    {
        $this->mount();
    }
    
    public function render()
    {
        return view('livewire.product-list');
    }
}