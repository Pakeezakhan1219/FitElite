<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>FitElite Order Confirmation</title>
</head>

<body style="margin:0;padding:0;background:#f5f7fa;font-family:Arial,Helvetica,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
        <tr>
            <td align="center">

                <table width="650" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:10px;overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td align="center"
                            style="background:#16a34a;color:#ffffff;padding:30px;font-size:28px;font-weight:bold;">
                            FitElite
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding:35px;">
                            <h2 style="margin-top:0;color:#222;">
                                Thank you for your order!
                            </h2>

                            <p style="font-size:16px;color:#555;line-height:1.6;">
                                Hello <strong>{{ $order->full_name }}</strong>,
                            </p>

                            <p style="font-size:16px;color:#555;line-height:1.6;">
                                We've received your order and it's now being processed.
                            </p>

                            <hr style="border:none;border-top:1px solid #eeeeee;margin:25px 0;">

                            <h3>Order Details</h3>

                            <table width="100%" cellpadding="8" cellspacing="0">

                                <tr>
                                    <td><strong>Order Number</strong></td>
                                    <td>#FE-{{ str_pad($order->id,5,'0',STR_PAD_LEFT) }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Payment Method</strong></td>
                                    <td>{{ $order->payment_method }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Payment Status</strong></td>
                                    <td>{{ $order->payment_status }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Order Status</strong></td>
                                    <td>{{ $order->status }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Total</strong></td>
                                    <td>
                                        Rs. {{ number_format($order->total_amount,2) }}
                                    </td>
                                </tr>

                            </table>

                            <hr style="border:none;border-top:1px solid #eeeeee;margin:25px 0;">

                            <h3>Shipping Address</h3>

                            <p style="line-height:1.7;color:#555;">
                                {{ $order->full_name }}<br>
                                {{ $order->shipping_address }}<br>
                                {{ $order->city }}<br>
                                {{ $order->postal_code }}
                            </p>

                            <hr style="border:none;border-top:1px solid #eeeeee;margin:25px 0;">

                            <h3>Items Ordered</h3>

                            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">

                                <thead>
                                    <tr style="background:#f3f4f6;">
                                        <th align="left">Product</th>
                                        <th align="center">Qty</th>
                                        <th align="right">Price</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($order->items as $item)

                                        <tr>

                                            <td>{{ $item->product->name }}</td>

                                            <td align="center">
                                                {{ $item->quantity }}
                                            </td>

                                            <td align="right">
                                                Rs. {{ number_format($item->subtotal,2) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                            <p style="margin-top:40px;color:#666;">
                                Thank you for shopping with <strong>FitElite</strong>.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->

                    <tr>

                        <td align="center"
                            style="padding:20px;background:#f9fafb;color:#888;font-size:13px;">

                            © {{ date('Y') }} FitElite. All rights reserved.

                        </td>

                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>