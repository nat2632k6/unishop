@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Đơn hàng của tôi</h1>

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

        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Mã đơn: {{ $order->order_code ?? 'ORD' . str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</h3>
                            <p class="text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold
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
                    </div>

                    <div class="border-t border-gray-200 pt-4 mb-4">
                        <div class="space-y-3">
                            @foreach($order->orderItems->take(2) as $item)
                            <div class="flex gap-4">
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                    <p class="text-sm text-gray-600">Số lượng: {{ $item->quantity }}</p>
                                </div>
                                <p class="font-bold text-gray-900">{{ number_format($item->price * $item->quantity) }}đ</p>
                            </div>
                            @endforeach
                            
                            @if($order->orderItems->count() > 2)
                            <p class="text-sm text-gray-600">Và {{ $order->orderItems->count() - 2 }} sản phẩm khác...</p>
                            @endif
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <div>
                            <p class="text-sm text-gray-600">Tổng tiền</p>
                            <p class="text-2xl font-bold text-red-500">{{ number_format($order->total_amount) }}đ</p>
                        </div>
                        <div class="flex gap-3">
                            @if($order->status === 'pending')
                            <form action="{{ route('my-orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
                                @csrf
                                <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-600 transition-colors">
                                    Hủy đơn
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('my-orders.show', $order->id) }}" 
                               class="bg-black text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-800 transition-colors">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Chưa có đơn hàng nào</h3>
                <p class="text-gray-500 mb-8">Bạn chưa đặt đơn hàng nào</p>
                <a href="{{ route('home') }}" class="inline-block bg-black text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-800 transition-colors">
                    Mua sắm ngay
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
