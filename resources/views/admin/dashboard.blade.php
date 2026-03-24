@extends('admin.layout')

@section('title', 'Dashboard - Admin')
@section('page-title', 'Dashboard')

@section('content')

<!-- Thống kê tổng quan -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Tổng doanh thu</p>
                <p class="text-3xl font-bold text-black">{{ number_format($totalRevenue) }}đ</p>
                <p class="text-gray-400 text-xs mt-2">Tháng này: {{ number_format($monthRevenue) }}đ</p>
            </div>
            <div class="text-5xl">💰</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Tổng đơn hàng</p>
                <p class="text-3xl font-bold text-black">{{ $totalOrders }}</p>
                <p class="text-gray-400 text-xs mt-2">Chờ xử lý: {{ $pendingOrders }}</p>
            </div>
            <div class="text-5xl">📦</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Khách hàng</p>
                <p class="text-3xl font-bold text-black">{{ $totalCustomers }}</p>
                <p class="text-gray-400 text-xs mt-2">Đang giao: {{ $shippingOrders }}</p>
            </div>
            <div class="text-5xl">👥</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Sản phẩm</p>
                <p class="text-3xl font-bold text-black">{{ $totalProducts }}</p>
                <p class="text-gray-400 text-xs mt-2">Hôm nay: {{ number_format($todayRevenue) }}đ</p>
            </div>
            <div class="text-5xl">🛍️</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Biểu đồ doanh thu 7 ngày -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-xl font-bold">Doanh thu 7 ngày gần đây</h3>
        </div>
        <div class="p-6">
            <div class="space-y-3">
                @php
                    $maxRevenue = $revenueChart->max('total') ?: 1;
                @endphp
                @foreach($revenueChart as $data)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">{{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}</span>
                        <span class="font-semibold text-green-600">{{ number_format($data->total) }}đ</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-gradient-to-r from-green-400 to-green-600 h-3 rounded-full" 
                             style="width: {{ ($data->total / $maxRevenue) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Trạng thái đơn hàng -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-xl font-bold">Trạng thái đơn hàng</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @php
                    $statusLabels = [
                        'pending' => ['label' => 'Chờ xác nhận', 'color' => 'yellow'],
                        'confirmed' => ['label' => 'Đã xác nhận', 'color' => 'blue'],
                        'shipping' => ['label' => 'Đang giao', 'color' => 'purple'],
                        'completed' => ['label' => 'Hoàn thành', 'color' => 'green'],
                        'cancelled' => ['label' => 'Đã hủy', 'color' => 'red']
                    ];
                @endphp
                @foreach($statusLabels as $status => $info)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-{{ $info['color'] }}-500 mr-3"></div>
                        <span class="text-sm text-gray-600">{{ $info['label'] }}</span>
                    </div>
                    <span class="font-bold text-lg">{{ $ordersByStatus[$status] ?? 0 }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Top sản phẩm bán chạy -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-xl font-bold">Top 5 sản phẩm bán chạy</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($topProducts as $index => $product)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold mr-3">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <p class="font-medium">{{ $product->product_name }}</p>
                            <p class="text-xs text-gray-500">Đã bán: {{ $product->total_sold }} sản phẩm</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-16 bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-400 to-purple-600 h-2 rounded-full" 
                                 style="width: {{ ($product->total_sold / $topProducts->first()->total_sold) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Đơn hàng gần đây -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="text-xl font-bold">Đơn hàng gần đây</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline text-sm">Xem tất cả →</a>
        </div>
        <div class="divide-y">
            @foreach($recentOrders as $order)
            <div class="p-4 hover:bg-gray-50">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-blue-600">{{ $order->order_code ?? 'ORD' . str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-sm text-gray-600">{{ $order->customer_name }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                        @elseif($order->status == 'shipping') bg-purple-100 text-purple-800
                        @elseif($order->status == 'completed') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ $order->status }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">{{ $order->created_at->diffForHumans() }}</span>
                    <span class="font-bold text-green-600">{{ number_format($order->total_amount) }}đ</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
