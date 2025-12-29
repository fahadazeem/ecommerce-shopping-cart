<!DOCTYPE html>
<html>
<head>
    <title>Low Stock Alert</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; border-radius: 5px; }
        .alert { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .product-info { background-color: #f8f9fa; padding: 15px; border-radius: 5px; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Low Stock Alert</h1>
            <p>Product is running low on stock and needs attention.</p>
        </div>
        
        <div class="alert">
            <h2>Action Required</h2>
            <p>The following product is below the low stock threshold:</p>
        </div>
        
        <div class="product-info">
            <h3>Product Details</h3>
            <p><strong>Product Name:</strong> {{ $product->name ?? 'Unknown Product' }}</p>
            <p><strong>Product ID:</strong> {{ $product->id ?? 'N/A' }}</p>
            <p><strong>Current Stock:</strong> {{ $product->stock_quantity ?? 0 }} units</p>
            <p><strong>Low Stock Threshold:</strong> {{ $product->low_stock_threshold ?? 10 }} units</p>
            <p><strong>Price:</strong> ${{ number_format($product->price ?? 0, 2) }}</p>
            
            @if(($product->stock_quantity ?? 0) == 0)
                <p style="color: #dc3545; font-weight: bold;">OUT OF STOCK!</p>
            @elseif(($product->stock_quantity ?? 0) <= ($product->low_stock_threshold ?? 10))
                <p style="color: #ffc107; font-weight: bold;">LOW STOCK - Reorder immediately!</p>
            @endif
        </div>
        
        <div class="footer">
            <p>This is an automated alert from {{ config('app.name', 'E-commerce System') }}</p>
            <p>Time: {{ now()->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</body>
</html>