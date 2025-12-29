<?php

namespace App\Console\Commands;

use App\Models\CartItem;
use App\Models\OrderItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendDailySalesReport extends Command
{
    protected $signature = 'report:daily-sales';
    protected $description = 'Send daily sales report to admin';

    public function handle()
    {
        $today = Carbon::today();
        
        // Get all order items from today's orders
        $sales = OrderItem::with('order')
            ->whereHas('order', function ($query) use ($today) {
                $query->whereDate('created_at', $today);
            })
            ->get()
            ->groupBy('product_id')
            ->map(function ($items) {
                $firstItem = $items->first();
                return [
                    'product' => $firstItem->product_name,
                    'quantity' => $items->sum('quantity'),
                    'revenue' => $items->sum('total'),
                ];
            });
        
        $totalRevenue = $sales->sum('revenue');
        $totalItemsSold = $sales->sum('quantity');
        $adminEmail = config('mail.admin_email', 'admin@example.com');
        
        $data = [
            'sales' => $sales,
            'totalRevenue' => $totalRevenue,
            'totalItemsSold' => $totalItemsSold,
            'date' => $today->format('Y-m-d')
        ];
        
        if ($sales->isEmpty()) {
            $this->info('No sales today. Report not sent.');
            return;
        }

        Mail::send('emails.daily-sales-report', $data, function ($message) use ($adminEmail, $today) {
            $message->to($adminEmail)
                    ->subject('Daily Sales Report - ' . $today->format('Y-m-d'));
        });

        $this->info('Daily sales report sent successfully to ' . $adminEmail);
    }
}