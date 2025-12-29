<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

class Checkout extends Component
{
    #[Layout('layouts.app')]
    
    public $cartItems;
    public $subtotal = 0;
    public $tax = 0;
    public $total = 0;
    public $shipping = 5.99;
    public $taxRate = 0.08;
    
    // Shipping Address
    #[Validate('required|min:2')]
    public $shippingFirstName = '';
    
    #[Validate('required|min:2')]
    public $shippingLastName = '';
    
    #[Validate('required|email')]
    public $shippingEmail = '';
    
    #[Validate('required')]
    public $shippingPhone = '';
    
    #[Validate('required')]
    public $shippingAddress1 = '';
    
    public $shippingAddress2 = '';
    
    #[Validate('required')]
    public $shippingCity = '';
    
    #[Validate('required')]
    public $shippingState = '';
    
    #[Validate('required')]
    public $shippingPostalCode = '';
    
    #[Validate('required')]
    public $shippingCountry = 'US';
    
    // Billing Address
    public $sameAsShipping = true;
    
    public $billingFirstName = '';
    public $billingLastName = '';
    public $billingAddress1 = '';
    public $billingAddress2 = '';
    public $billingCity = '';
    public $billingState = '';
    public $billingPostalCode = '';
    
    // Payment
    #[Validate('required')]
    public $paymentMethod = 'credit_card';
    
    public $cardNumber = '';
    public $cardExpiry = '';
    public $cardCvv = '';
    public $cardName = '';
    
    public $orderNotes = '';
    
    // Validation rules for billing address
    protected function rules()
    {
        $rules = [
            'shippingFirstName' => 'required|min:2',
            'shippingLastName' => 'required|min:2',
            'shippingEmail' => 'required|email',
            'shippingPhone' => 'required',
            'shippingAddress1' => 'required',
            'shippingCity' => 'required',
            'shippingState' => 'required',
            'shippingPostalCode' => 'required',
            'shippingCountry' => 'required',
            'paymentMethod' => 'required',
        ];
        
        if ($this->paymentMethod === 'credit_card') {
            $rules['cardName'] = 'required|min:2';
            $rules['cardNumber'] = 'required|min:12';
            $rules['cardExpiry'] = 'required';
            $rules['cardCvv'] = 'required|digits:3';
        }
        
        // Billing address validation only if different from shipping
        if (!$this->sameAsShipping) {
            $rules['billingFirstName'] = 'required|min:2';
            $rules['billingLastName'] = 'required|min:2';
            $rules['billingAddress1'] = 'required';
            $rules['billingCity'] = 'required';
            $rules['billingState'] = 'required';
            $rules['billingPostalCode'] = 'required';
        }
        
        return $rules;
    }
    
    protected $messages = [
        'shippingFirstName.required' => 'Shipping first name is required.',
        'shippingLastName.required' => 'Shipping last name is required.',
        'shippingEmail.required' => 'Shipping email is required.',
        'shippingPhone.required' => 'Shipping phone is required.',
        'shippingAddress1.required' => 'Shipping address is required.',
        'shippingCity.required' => 'Shipping city is required.',
        'shippingState.required' => 'Shipping state is required.',
        'shippingPostalCode.required' => 'Shipping postal code is required.',
        'cardName.required' => 'Cardholder name is required for credit card payment.',
        'cardNumber.required' => 'Card number is required for credit card payment.',
        'cardExpiry.required' => 'Expiry date is required for credit card payment.',
        'cardCvv.required' => 'CVV is required for credit card payment.',
    ];
    
    public function mount()
    {
        $this->loadCart();
        $this->loadUserData();
    }
    
    public function loadCart()
    {
        $this->cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();
            
        $this->subtotal = $this->cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
        
        $this->tax = $this->subtotal * $this->taxRate;
        $this->total = $this->subtotal + $this->tax + $this->shipping;
    }
    
    public function loadUserData()
    {
        $user = Auth::user();
        $this->shippingEmail = $user->email;
        
        $shippingAddress = $user->shippingAddress();
        if ($shippingAddress) {
            $this->shippingFirstName = $shippingAddress->first_name;
            $this->shippingLastName = $shippingAddress->last_name;
            $this->shippingPhone = $shippingAddress->phone;
            $this->shippingAddress1 = $shippingAddress->address_line_1;
            $this->shippingAddress2 = $shippingAddress->address_line_2 ?? '';
            $this->shippingCity = $shippingAddress->city;
            $this->shippingState = $shippingAddress->state;
            $this->shippingPostalCode = $shippingAddress->postal_code;
            $this->shippingCountry = $shippingAddress->country;
        }
        
        $this->syncBillingAddress();
    }
    
    public function updatedSameAsShipping($value)
    {
        if ($value) {
            $this->syncBillingAddress();
        }
    }
    
    public function updatedPaymentMethod($value)
    {
        if ($value !== 'credit_card') {
            $this->resetValidation(['cardName', 'cardNumber', 'cardExpiry', 'cardCvv']);
        }
    }
    
    public function syncBillingAddress()
    {
        if ($this->sameAsShipping) {
            $this->billingFirstName = $this->shippingFirstName;
            $this->billingLastName = $this->shippingLastName;
            $this->billingAddress1 = $this->shippingAddress1;
            $this->billingAddress2 = $this->shippingAddress2;
            $this->billingCity = $this->shippingCity;
            $this->billingState = $this->shippingState;
            $this->billingPostalCode = $this->shippingPostalCode;
        }
    }
    
    public function placeOrder()
    {
        // Validate all fields
        $this->validate();
        
        if ($this->cartItems->isEmpty()) {
            session()->flash('error', 'Your cart is empty!');
            return;
        }
        
        // Determine payment status based on method
        $paymentStatus = $this->paymentMethod === 'credit_card' ? 'paid' : 'pending';
        
        // Create shipping address
        $shippingAddress = Address::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'type' => 'shipping',
                'is_default' => true,
            ],
            [
                'first_name' => $this->shippingFirstName,
                'last_name' => $this->shippingLastName,
                'email' => $this->shippingEmail,
                'phone' => $this->shippingPhone,
                'address_line_1' => $this->shippingAddress1,
                'address_line_2' => $this->shippingAddress2,
                'city' => $this->shippingCity,
                'state' => $this->shippingState,
                'postal_code' => $this->shippingPostalCode,
                'country' => $this->shippingCountry,
            ]
        );
        
        // Create billing address if different
        if (!$this->sameAsShipping) {
            Address::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'type' => 'billing',
                    'is_default' => true,
                ],
                [
                    'first_name' => $this->billingFirstName,
                    'last_name' => $this->billingLastName,
                    'email' => $this->shippingEmail,
                    'phone' => $this->shippingPhone,
                    'address_line_1' => $this->billingAddress1,
                    'address_line_2' => $this->billingAddress2,
                    'city' => $this->billingCity,
                    'state' => $this->billingState,
                    'postal_code' => $this->billingPostalCode,
                    'country' => $this->shippingCountry,
                ]
            );
        }
        
        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => Order::generateOrderNumber(),
            'subtotal' => $this->subtotal,
            'tax' => $this->tax,
            'shipping' => $this->shipping,
            'total' => $this->total,
            'status' => 'pending',
            'payment_method' => $this->paymentMethod,
            'payment_status' => $paymentStatus,
            'shipping_method' => 'standard',
            'notes' => $this->orderNotes,
        ]);
        
        // Create order items
        foreach ($this->cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'product_name' => $cartItem->product->name,
                'price' => $cartItem->product->price,
                'quantity' => $cartItem->quantity,
                'total' => $cartItem->quantity * $cartItem->product->price,
            ]);
        }
        
        // Clear cart
        CartItem::where('user_id', Auth::id())->delete();
        
        // Dispatch low stock alerts
        foreach ($this->cartItems as $cartItem) {
            if ($cartItem->product->isLowStock()) {
                \App\Jobs\LowStockAlerts::dispatch($cartItem->product);
            }
        }
        
        // Send email notification
        // Mail::to($this->shippingEmail)->send(new \App\Mail\OrderConfirmation($order));
        
        session()->flash('order_success', $order->order_number);
        return redirect()->route('orders.show', $order->id);
    }
    
    public function render()
    {
        return view('livewire.checkout');
    }
}