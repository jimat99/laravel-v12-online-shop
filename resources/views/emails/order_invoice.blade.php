<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Invoice</title>
</head>
<body style="font-family: Arial, sans-serif;">

    <h2>Thank you for your order!</h2>

    <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
    <p><strong>Date:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

    <hr>

    <h3>Shipping Information</h3>
    <p>
        {{ $order->shipping_name }}<br>
        {{ $order->shipping_phone }}<br>
        {{ $order->shipping_address }}
    </p>

    <hr>

    <h3>Order Items</h3>

    <table width="100%" border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th align="left">Product</th>
                <th align="right">Price</th>
                <th align="center">Qty</th>
                <th align="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Product deleted' }}</td>
                    <td align="right">Rp {{ number_format($item->price) }}</td>
                    <td align="center">{{ $item->quantity }}</td>
                    <td align="right">
                        Rp {{ number_format($item->price * $item->quantity) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align: right;">
        Total: Rp {{ number_format($order->total_price) }}
    </h3>

    <hr>

    <p>
        We will notify you once your order is processed.
    </p>

</body>
</html>