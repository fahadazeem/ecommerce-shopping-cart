<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class LowStockAlerts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function handle()
    {
        $adminEmail = config('mail.admin_email', 'admin@example.com');
        
        if (!$adminEmail) {
            \Log::warning('No admin email configured for low stock alerts');
            return;
        }
        
        $data = ['product' => $this->product];
        
        try {
            Mail::send('emails.low-stock', $data, function ($message) use ($adminEmail) {
                $message->to($adminEmail)
                        ->subject('Low Stock Alert: ' . $this->product->name);
            });
            
            \Log::info('Low stock alert sent for product: ' . $this->product->name);
        } catch (\Exception $e) {
            \Log::error('Failed to send low stock alert: ' . $e->getMessage());
        }
    }
}