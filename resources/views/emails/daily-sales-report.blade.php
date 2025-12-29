<!DOCTYPE html>
<html>
<head>
    <title>Daily Sales Report</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; border-radius: 5px; text-align: center; }
        .summary { background-color: #e7f3ff; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #dee2e6; }
        .table th { background-color: #f8f9fa; font-weight: bold; }
        .highlight { background-color: #d4edda; padding: 10px; border-radius: 5px; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Daily Sales Report</h1>
            <h2>{{ isset($date) ? $date : now()->format('Y-m-d') }}</h2>
        </div>
        
        <div class="summary">
            <h2>Summary</h2>
            <div class="highlight">
                <p><strong>Total Revenue:</strong> ${{ number_format($totalRevenue ?? 0, 2) }}</p>
                <p><strong>Total Items Sold:</strong> {{ $totalItemsSold ?? 0 }}</p>
                <p><strong>Number of Products Sold:</strong> {{ isset($sales) ? $sales->count() : 0 }}</p>
            </div>
        </div>
        
        @if(!isset($sales) || $sales->isEmpty())
            <div style="background-color: #fff3cd; padding: 20px; border-radius: 5px;">
                <h3>No sales recorded today.</h3>
            </div>
        @else
            <h2>Product Sales Details</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity Sold</th>
                        <th>Revenue</th>
                        <th>Average Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale['product'] ?? 'Unknown' }}</td>
                        <td>{{ $sale['quantity'] ?? 0 }}</td>
                        <td>${{ number_format($sale['revenue'] ?? 0, 2) }}</td>
                        <td>${{ number_format(($sale['revenue'] ?? 0) / max(1, ($sale['quantity'] ?? 1)), 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <h3>Top Selling Products</h3>
            <ol>
                @php
                    $sortedSales = $sales->sortByDesc('quantity');
                @endphp
                @foreach($sortedSales->take(5) as $sale)
                <li><strong>{{ $sale['product'] ?? 'Unknown' }}</strong> - {{ $sale['quantity'] ?? 0 }} units (${{ number_format($sale['revenue'] ?? 0, 2) }})</li>
                @endforeach
            </ol>
        @endif
        
        <div class="footer">
            <p>Report generated automatically by {{ config('app.name', 'E-commerce System') }}</p>
            <p>Generated at: {{ now()->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</body>
</html>