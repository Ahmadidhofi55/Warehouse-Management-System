<!DOCTYPE html>
<html>
<head>
    <title>{{ $reportTitle }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1, h2, h3 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            margin-bottom: 30px;
        }
        .footer {
            text-align: right;
            margin-top: 30px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $reportTitle }}</h1>
        <p style="text-align: center;">Generated On: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>

    <h2>Critical Stock Products</h2>
    @if($allCriticalProducts->isEmpty())
        <p>No critical stock products found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Current Stock</th>
                    <th>Min Level</th>
                    <th>Max Level</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allCriticalProducts as $product)
                    @php
                        $currentStock = $product->stock_quantity;
                        $minStock = $product->min_stock_level;
                        $statusText = 'Normal';
                        if ($currentStock <= $minStock) {
                            $statusText = 'Critical';
                        }
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $currentStock }}</td>
                        <td>{{ $minStock }}</td>
                        <td>{{ $product->max_stock_level ?? 'N/A' }}</td>
                        <td style="color: {{ $statusText == 'Critical' ? 'red' : 'green' }}">{{ $statusText }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Recent System Activities</h2>
    @if($allActivities->isEmpty())
        <p>No recent activities found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Time</th>
                    <th>User</th>
                    <th>Activity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allActivities as $activity)
                    <tr>
                        <td>{{ $activity->created_at->format('d M Y H:i:s') }}</td>
                        <td>{{ $activity->user->name ?? 'System' }}</td>
                        <td>{{ $activity->action }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Page 1 of 1
    </div>
</body>
</html>
