<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Outbound Order - {{ $outboundOrder->order_number }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #343a40;
        }
        .info-section {
            width: 100%;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            box-sizing: border-box;
        }
        .info-section p {
            margin: 0 0 5px 0;
        }
        .info-section .label {
            font-weight: bold;
            display: inline-block;
            width: 100px; /* Disesuaikan agar pas */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #495057;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 9px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>OUTBOUND ORDER DETAILS</h1>
            <h2>Order Number: {{ $outboundOrder->order_number }}</h2>
        </div>

        <div class="info-section">
            <p><span class="label">Customer:</span> {{ $outboundOrder->customer->customer_name ?? 'N/A' }}</p>
            <p><span class="label">Order Date:</span> {{ $outboundOrder->order_date->format('d M Y') }}</p>
            <p><span class="label">Shipping Date:</span> {{ $outboundOrder->shipping_date ? $outboundOrder->shipping_date->format('d M Y') : 'N/A' }}</p>
            <p><span class="label">Status:</span> {{ ucfirst($outboundOrder->status) }}</p>
        </div>

        <h3>Order Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>SKU</th>
                    <th>Quantity Ordered</th>
                </tr>
            </thead>
            <tbody>
               @forelse($outboundOrder->details as $detail)
                    <tr>
                        <td>{{ $detail->product->name ?? 'N/A' }}</td>
                        <td>{{ $detail->product->sku ?? 'N/A' }}</td>
                        <td>{{ $detail->quantity_ordered }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No items found for this order.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            Generated on {{ now()->format('d M Y H:i:s') }}
            <br>
            Warehouse Management System
        </div>
    </div>
</body>
</html>
