@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <!-- Thông báo thành công -->
            <div class="bg-white rounded-lg shadow-sm p-8 text-center mb-8">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Đặt hàng thành công!</h1>
                <p class="text-gray-600 mb-4">Cảm ơn bạn đã mua sắm tại UniShop. Đơn hàng của bạn đã được tiếp nhận.</p>
                <p class="text-sm text-gray-500">Mã đơn hàng: <span class="font-semibold">#{{ $order->id }}</span></p>
            </div>

            <!-- Thông tin đơn hàng -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4">Thông tin đơn hàng</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <h3 class="font-medium text-gray-700">Thông tin khách hàng</h3>
                        <p class="text-gray-900">{{ $order->customer_name }}</p>
                        <p class="text-gray-600">{{ $order->customer_email }}</p>
                        <p class="text-gray-600">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-700">Địa chỉ giao hàng</h3>
                        <p class="text-gray-600">{{ $order->shipping_address }}</p>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="font-medium text-gray-700 mb-3">Chi tiết sản phẩm</h3>
                    <div class="space-y-3">
                        @foreach($order->orderItems as $item)
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="font-medium">{{ $item->product_name }}</span>
                                    <span class="text-gray-500 ml-2">x{{ $item->quantity }}</span>
                                </div>
                                <span class="font-semibold">{{ number_format($item->price * $item->quantity) }}đ</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4 mt-4">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold">Tổng cộng:</span>
                        <span class="text-xl font-bold text-red-500">{{ number_format($order->total_amount) }}đ</span>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800">
                        <strong>Phương thức thanh toán:</strong> 
                        {{ $order->payment_method == 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản ngân hàng' }}
                    </p>
                </div>
            </div>

            <!-- Thông tin tiếp theo -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4">Thông tin quan trọng</h2>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Chúng tôi sẽ gọi điện xác nhận đơn hàng trong vòng 24h</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Đơn hàng sẽ được giao trong 2-3 ngày làm việc</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-purple-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                        <span>Email xác nhận đã được gửi đến {{ $order->customer_email }}</span>
                    </div>
                </div>
            </div>

            <!-- Nút hành động -->
            <div class="flex gap-4">
                <a href="{{ route('home') }}" class="flex-1 bg-black text-white py-3 rounded-lg text-center font-semibold hover:bg-gray-800">
                    Tiếp tục mua sắm
                </a>
                <button onclick="window.print()" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-lg text-center font-semibold hover:bg-gray-300">
                    In đơn hàng
                </button>
            </div>
        </div>
    </div>
</div>

@endsection