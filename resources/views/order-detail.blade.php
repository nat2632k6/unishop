@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
        <div class="mb-6">
            <a href="{{ route('my-orders.index') }}" class="text-gray-600 hover:text-black flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Quay lại danh sách đơn hàng
            </a>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Mã đơn: {{ $order->order_code ?? 'ORD' . str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</h1>
                    <p class="text-gray-600">Đặt ngày {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="px-6 py-3 rounded-full text-lg font-semibold
                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                    @elseif($order->status == 'shipping') bg-purple-100 text-purple-800
                    @elseif($order->status == 'delivered') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800
                    @endif">
                    @if($order->status == 'pending') Chờ xác nhận
                    @elseif($order->status == 'confirmed') Đã xác nhận
                    @elseif($order->status == 'shipping') Đang giao
                    @elseif($order->status == 'delivered') Đã giao
                    @else Đã hủy
                    @endif
                </span>
            </div>

            <!-- Timeline theo dõi đơn hàng -->
            <div class="mb-8 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6">
                <h3 class="font-semibold text-gray-900 mb-6 text-lg">Theo dõi đơn hàng</h3>
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <!-- Bước 1: Chờ xác nhận -->
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-2 {{ in_array($order->status, ['pending', 'confirmed', 'shipping', 'delivered']) ? 'bg-blue-500 text-white shadow-lg' : 'bg-gray-300 text-gray-600' }}">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-center">Đặt hàng</p>
                            <p class="text-xs text-gray-600 text-center mt-1">{{ $order->created_at->format('d/m H:i') }}</p>
                        </div>

                        <!-- Đường nối 1 -->
                        <div class="flex-1 h-1 {{ in_array($order->status, ['confirmed', 'shipping', 'delivered']) ? 'bg-blue-500' : 'bg-gray-300' }}"></div>

                        <!-- Bước 2: Xác nhận -->
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-2 {{ in_array($order->status, ['confirmed', 'shipping', 'delivered']) ? 'bg-blue-500 text-white shadow-lg' : 'bg-gray-300 text-gray-600' }}">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-center">Xác nhận</p>
                            @if(in_array($order->status, ['confirmed', 'shipping', 'delivered']))
                                <p class="text-xs text-gray-600 text-center mt-1">{{ $order->updated_at->format('d/m H:i') }}</p>
                            @else
                                <p class="text-xs text-gray-500 text-center mt-1">Chờ xử lý</p>
                            @endif
                        </div>

                        <!-- Đường nối 2 -->
                        <div class="flex-1 h-1 {{ in_array($order->status, ['shipping', 'delivered']) ? 'bg-purple-500' : 'bg-gray-300' }}"></div>

                        <!-- Bước 3: Đang giao -->
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-2 {{ in_array($order->status, ['shipping', 'delivered']) ? 'bg-purple-500 text-white shadow-lg' : 'bg-gray-300 text-gray-600' }}">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                                    <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-center">Đang giao</p>
                            @if(in_array($order->status, ['shipping', 'delivered']))
                                <p class="text-xs text-gray-600 text-center mt-1">{{ $order->updated_at->format('d/m H:i') }}</p>
                            @else
                                <p class="text-xs text-gray-500 text-center mt-1">Chờ giao</p>
                            @endif
                        </div>

                        <!-- Đường nối 3 -->
                        <div class="flex-1 h-1 {{ $order->status == 'delivered' ? 'bg-green-500' : 'bg-gray-300' }}"></div>

                        <!-- Bước 4: Hoàn thành -->
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center mb-2 {{ $order->status == 'delivered' ? 'bg-green-500 text-white shadow-lg' : 'bg-gray-300 text-gray-600' }}">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-center">Hoàn thành</p>
                            @if($order->status == 'delivered')
                                <p class="text-xs text-gray-600 text-center mt-1">{{ $order->updated_at->format('d/m H:i') }}</p>
                            @else
                                <p class="text-xs text-gray-500 text-center mt-1">Chờ hoàn tất</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-gray-900 mb-3">Thông tin người nhận</h3>
                    <p class="text-gray-700"><strong>Tên:</strong> {{ $order->customer_name }}</p>
                    <p class="text-gray-700"><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p class="text-gray-700"><strong>SĐT:</strong> {{ $order->customer_phone }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-gray-900 mb-3">Địa chỉ giao hàng</h3>
                    <p class="text-gray-700">{{ $order->shipping_address }}</p>
                </div>
            </div>

            <h3 class="font-semibold text-gray-900 mb-4 text-xl">Sản phẩm đã đặt</h3>
            <div class="space-y-4 mb-6">
                @foreach($order->orderItems as $item)
                <div class="flex gap-4 p-4 border border-gray-200 rounded-lg">
                    <div class="w-20 h-20 bg-gray-100 rounded-lg flex-shrink-0"></div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 mb-1">{{ $item->product_name }}</h4>
                        <p class="text-gray-600">Số lượng: {{ $item->quantity }}</p>
                        <p class="text-gray-600">Đơn giá: {{ number_format($item->price) }}đ</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-xl text-gray-900">{{ number_format($item->price * $item->quantity) }}đ</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="border-t border-gray-200 pt-6">
                <div class="space-y-3 max-w-md ml-auto">
                    <div class="flex justify-between text-gray-700">
                        <span>Tạm tính</span>
                        <span class="font-semibold">{{ number_format($order->total_amount - ($order->shipping_fee ?? 0) + ($order->discount ?? 0)) }}đ</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Phí vận chuyển</span>
                        <span class="font-semibold text-blue-600">{{ number_format($order->shipping_fee ?? 0) }}đ</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between text-gray-700">
                        <span>Giảm giá</span>
                        <span class="font-semibold text-green-600">-{{ number_format($order->discount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-xl font-bold text-gray-900 pt-3 border-t border-gray-200">
                        <span>Tổng cộng</span>
                        <span class="text-red-500">{{ number_format($order->total_amount) }}đ</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800">
                    <strong>Phương thức thanh toán:</strong> 
                    {{ $order->payment_method == 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản ngân hàng' }}
                </p>
            </div>

            @if($order->status === 'pending')
            <div class="mt-6">
                <form action="{{ route('my-orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
                    @csrf
                    <button type="submit" class="w-full bg-red-500 text-white py-4 rounded-xl font-bold text-lg hover:bg-red-600 transition-colors">
                        HỦY ĐƠN HÀNG
                    </button>
                </form>
                <p class="text-sm text-gray-500 text-center mt-3">
                    * Chỉ có thể hủy đơn hàng khi đang chờ xác nhận
                </p>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
