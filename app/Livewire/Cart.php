<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CartItem;
use Livewire\Attributes\Layout;

class Cart extends Component
{
    public $cartItems;
    public $subtotal = 0;
    public $tax = 0;
    public $total = 0;
    public $taxRate = 0.08; // 8% tax
    
    protected $listeners = ['cart-updated' => 'updateCart'];
    
    #[Layout('layouts.app')]
    public function mount()
    {
        $this->updateCart();
    }
    
    public function updateCart()
    {
        $this->cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();
        
        $this->calculateTotals();
    }
    
    public function calculateTotals()
    {
        $this->subtotal = $this->cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
        
        $this->tax = $this->subtotal * $this->taxRate;
        $this->total = $this->subtotal + $this->tax;
    }
    
    public function incrementQuantity($cartItemId)
    {
        $cartItem = CartItem::find($cartItemId);
        if ($cartItem && $cartItem->product->stock_quantity > 0) {
            $cartItem->increment('quantity');
            $cartItem->product->decrement('stock_quantity');
            
            if ($cartItem->product->isLowStock()) {
                \App\Jobs\LowStockAlerts::dispatch($cartItem->product);
            }
            
            $this->updateCart();
            $this->dispatch('cart-updated');
        }
    }
    
    public function decrementQuantity($cartItemId)
    {
        $cartItem = CartItem::find($cartItemId);
        if ($cartItem && $cartItem->quantity > 1) {
            $cartItem->decrement('quantity');
            $cartItem->product->increment('stock_quantity');
            $this->updateCart();
            $this->dispatch('cart-updated');
        }
    }
    
    public function removeItem($cartItemId)
    {
        $cartItem = CartItem::find($cartItemId);
        if ($cartItem) {
            // Return stock to inventory
            $cartItem->product->increment('stock_quantity', $cartItem->quantity);
            $cartItem->delete();
            
            $this->updateCart();
            $this->dispatch('cart-updated');
            
            session()->flash('message', 'Item removed from cart.');
        }
    }
    
    public function clearCart()
    {
        $cartItems = CartItem::where('user_id', auth()->id())->get();
        
        // Return all stock to inventory
        foreach ($cartItems as $item) {
            $item->product->increment('stock_quantity', $item->quantity);
            $item->delete();
        }
        
        $this->updateCart();
        $this->dispatch('cart-updated');
        
        session()->flash('message', 'Cart cleared successfully.');
    }
    
    // public function checkout()
    // {
    //     Here you would integrate with a payment gateway
    //     $this->clearCart();
    //     session()->flash('message', 'Checkout successful! Thank you for your purchase.');
    // }

    public function checkout()
    {
        // Instead of clearing cart, redirect to checkout page
        return redirect()->route('checkout');
    }
    
    public function render()
    {
        return view('livewire.cart');
    }
}