<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Livewire\Attributes\Layout;

class OrderDetail extends Component
{
    #[Layout('layouts.app')]
    
    public $order;
    public $orderId;
    
    public function mount($id)
    {
        $this->orderId = $id;
        $this->order = Order::with(['items.product', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
    }
    
    public function render()
    {
        return view('livewire.order-detail');
    }
}