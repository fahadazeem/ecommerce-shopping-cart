<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Livewire\Attributes\Layout;

class Orders extends Component
{
    #[Layout('layouts.app')]
    
    public $orders;
    
    public function mount()
    {
        $this->orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
    }
    
    public function render()
    {
        return view('livewire.orders');
    }
}