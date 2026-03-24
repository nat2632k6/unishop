<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn #{{ $order->order_code ?? 'ORD' . str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 28px; }
        .info { margin: 20px 0; }
        .info-row { display: flex; margin: 5px 0; }
        .info-label { width: 150px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; font-weight: bold; }
        .total { text-align: right; margin-top: 20px; font-size: 18px; }
        .footer { margin-top: 50px; text-align: center; color: #666; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #000; color: #fff; border: none; cursor: pointer;">In hóa đơn</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #666; color: #fff; border: none; cursor: pointer; margin-left: 10px;">Đóng</button>
    </div>

    <div class="header">
        <h1>UNISHOP</h1>
        <p>Địa chỉ: 123 Đường ABC, TP.HCM | SĐT: 0123 456 789</p>
        <h2>HÓA ĐƠN BÁN HÀNG</h2>
        <p>Mã đơn: <strong>{{ $order->order_code ?? 'ORD' . str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong></p>
        <p>Ngày: {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="info">
        <h3>Thông tin khách hàng</h3>
        <div class="info-row">
            <div class="info-label">Họ tên:</div>
            <div>{{ $order->customer_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Số điện thoại:</div>
            <div>{{ $order->customer_phone }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Email:</div>
            <div>{{ $order->customer_email ?? 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Địa chỉ:</div>
            <div>{{ $order->shipping_address }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price) }}đ</td>
                <td>{{ number_format($item->price * $item->quantity) }}đ</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <p>Tổng tiền sản phẩm: <strong>{{ number_format($order->total_amount - ($order->shipping_fee ?? 0) + ($order->discount ?? 0)) }}đ</strong></p>
        @if($order->shipping_fee > 0)
        <p>Phí vận chuyển: <strong>{{ number_format($order->shipping_fee) }}đ</strong></p>
        @endif
        @if($order->discount > 0)
        <p>Giảm giá: <strong>-{{ number_format($order->discount) }}đ</strong></p>
        @endif
        <p style="font-size: 20px; margin-top: 10px;">Tổng thanh toán: <strong style="color: red;">{{ number_format($order->total_amount) }}đ</strong></p>
        <p>Phương thức thanh toán: <strong>{{ $order->payment_method == 'cod' ? 'COD' : 'Chuyển khoản' }}</strong></p>
    </div>

    <div class="footer">
        <p>Cảm ơn quý khách đã mua hàng!</p>
        <p>Hotline: 0123 456 789 | Email: info@unishop.vn</p>
    </div>
</body>
</html>
