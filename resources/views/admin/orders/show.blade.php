@extends('admin.layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Chi tiết đơn hàng</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                🖨️ In hóa đơn
            </a>
            <a href="{{ route('admin.orders.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                Quay lại
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Thông tin đơn hàng -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Thông tin cơ bản -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Thông tin đơn hàng</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Mã đơn hàng</p>
                        <p class="font-semibold text-lg text-blue-600">{{ $order->order_code ?? 'ORD' . str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Ngày đặt hàng</p>
                        <p class="font-semibold">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Thông tin khách hàng -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Thông tin khách hàng</h2>
                <div class="space-y-2">
                    <div class="flex">
                        <span class="text-gray-500 w-32">Tên:</span>
                        <span class="font-medium">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex">
                        <span class="text-gray-500 w-32">Số điện thoại:</span>
                        <span class="font-medium">{{ $order->customer_phone }}</span>
                    </div>
                    <div class="flex">
                        <span class="text-gray-500 w-32">Email:</span>
                        <span class="font-medium">{{ $order->customer_email ?? 'N/A' }}</span>
                    </div>
                    <div class="flex">
                        <span class="text-gray-500 w-32">Địa chỉ:</span>
                        <span class="font-medium">{{ $order->shipping_address }}</span>
                    </div>
                </div>
            </div>

            <!-- Sản phẩm -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Sản phẩm</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-4 border-b pb-4">
                        @php
                            $imagePath = $item->product && $item->product->image ? asset($item->product->image) : 'https://via.placeholder.com/80x80?text=No+Image';
                        @endphp
                        <img src="{{ $imagePath }}" 
                             alt="{{ $item->product_name }}" 
                             class="w-20 h-20 object-cover rounded">
                        <div class="flex-1">
                            <h3 class="font-semibold">{{ $item->product_name }}</h3>
                            <p class="text-sm text-gray-500">Số lượng: {{ $item->quantity }}</p>
                            <p class="text-sm text-gray-500">Đơn giá: {{ number_format($item->price) }}đ</p>
                            @php
                                $isPerfume = strpos($item->product_name, 'nước hoa') !== false || in_array($item->size, ['30ml', '50ml', '100ml', '150ml']);
                            @endphp
                            @if($item->color !== 'default' || $item->size !== 'default')
                            <div class="text-sm text-gray-600 mt-2">
                                @if($isPerfume)
                                    @if($item->color !== 'default')
                                    <p><strong>Mùi hương:</strong> {{ $item->color }}</p>
                                    @endif
                                    @if($item->size !== 'default')
                                    <p><strong>Dung tích:</strong> {{ $item->size }}</p>
                                    @endif
                                @else
                                    @if($item->color !== 'default')
                                    <p><strong>Màu:</strong> {{ $item->color }}</p>
                                    @endif
                                    @if($item->size !== 'default')
                                    <p><strong>Size:</strong> {{ $item->size }}</p>
                                    @endif
                                @endif
                            </div>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">{{ number_format($item->price * $item->quantity) }}đ</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Tổng tiền -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Thanh toán</h2>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Tổng tiền sản phẩm:</span>
                        <span>{{ number_format($order->total_amount - ($order->shipping_fee ?? 0) + ($order->discount ?? 0)) }}đ</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Phí vận chuyển:</span>
                        <span>{{ number_format($order->shipping_fee ?? 0) }}đ</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-red-600">
                        <span>Giảm giá:</span>
                        <span>-{{ number_format($order->discount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-lg font-bold border-t pt-2">
                        <span>Tổng thanh toán:</span>
                        <span class="text-red-600">{{ number_format($order->total_amount) }}đ</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Cập nhật trạng thái -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Cập nhật đơn hàng</h2>
                <div class="space-y-3 mb-4">
                    <div class="text-sm text-gray-600">
                        <p class="font-medium">Trạng thái hiện tại:</p>
                        <p class="text-lg font-semibold text-blue-600">
                            @switch($order->status)
                                @case('pending')
                                    Chờ xác nhận
                                    @break
                                @case('confirmed')
                                    Đã xác nhận
                                    @break
                                @case('shipping')
                                    Đang giao
                                    @break
                                @case('completed')
                                    Đã hoàn thành
                                    @break
                                @case('delivery_failed')
                                    Giao thất bại
                                    @break
                                @case('cancelled')
                                    Đã hủy
                                    @break
                            @endswitch
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    
                    @if($order->status === 'pending')
                        <button type="submit" name="action" value="next" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 font-medium">
                            Xác nhận đơn
                        </button>
                        <button type="submit" name="action" value="cancel" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 font-medium">
                            Hủy đơn
                        </button>
                    @elseif($order->status === 'confirmed')
                        <button type="submit" name="action" value="next" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-medium">
                            Bắt đầu giao hàng
                        </button>
                        <button type="submit" name="action" value="cancel" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 font-medium">
                            Hủy đơn
                        </button>
                    @elseif($order->status === 'shipping')
                        <button type="submit" name="action" value="delivered" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 font-medium">
                            Hoàn thành đơn
                        </button>
                        <button type="submit" name="action" value="delivery_failed" class="w-full bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 font-medium">
                            Giao thất bại
                        </button>
                    @elseif($order->status === 'completed')
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded text-center font-medium">
                            Đơn hàng đã hoàn thành
                        </div>
                    @elseif($order->status === 'delivery_failed')
                        <div class="bg-orange-100 border border-orange-400 text-orange-700 px-4 py-3 rounded text-center font-medium">
                            Giao hàng thất bại
                        </div>
                    @elseif($order->status === 'cancelled')
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-center font-medium">
                            Đơn hàng đã bị hủy
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium mb-2">Trạng thái thanh toán</label>
                        <select name="payment_status" class="w-full px-3 py-2 border rounded-lg">
                            <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                            <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Đơn vị vận chuyển</label>
                        <select name="shipping_carrier" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">Chọn đơn vị</option>
                            <option value="GHTK" {{ $order->shipping_carrier == 'GHTK' ? 'selected' : '' }}>GHTK</option>
                            <option value="GHN" {{ $order->shipping_carrier == 'GHN' ? 'selected' : '' }}>GHN</option>
                            <option value="Viettel Post" {{ $order->shipping_carrier == 'Viettel Post' ? 'selected' : '' }}>Viettel Post</option>
                            <option value="J&T Express" {{ $order->shipping_carrier == 'J&T Express' ? 'selected' : '' }}>J&T Express</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Mã vận đơn</label>
                        <input type="text" name="tracking_code" value="{{ $order->tracking_code }}" 
                               class="w-full px-3 py-2 border rounded-lg">
                    </div>
                </form>
            </div>

            <!-- Thông tin thanh toán & vận chuyển -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Thông tin khác</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Phương thức thanh toán</p>
                        <p class="font-medium">{{ $order->payment_method == 'cod' ? 'COD' : 'Chuyển khoản' }}</p>
                    </div>
                    @if($order->shipping_carrier)
                    <div>
                        <p class="text-sm text-gray-500">Đơn vị vận chuyển</p>
                        <p class="font-medium">{{ $order->shipping_carrier }}</p>
                    </div>
                    @endif
                    @if($order->tracking_code)
                    <div>
                        <p class="text-sm text-gray-500">Mã vận đơn</p>
                        <p class="font-medium">{{ $order->tracking_code }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
