@extends('admin.layout')

@section('title', 'Chi tiết Khách hàng')
@section('page-title', 'Chi tiết Khách hàng: ' . $user->name)

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline">← Quay lại danh sách</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Thông tin khách hàng -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold mb-4">Thông tin cá nhân</h3>
        <div class="space-y-3">
            <div>
                <p class="text-sm text-gray-600">Tên</p>
                <p class="font-semibold">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Email</p>
                <p class="font-semibold">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Ngày đăng ký</p>
                <p class="font-semibold">{{ $user->created_at->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Tổng chi tiêu</p>
                <p class="font-bold text-green-600 text-xl">{{ number_format($totalSpent) }}đ</p>
            </div>
        </div>
    </div>

    <!-- Lịch sử đơn hàng -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold mb-4">Lịch sử mua hàng ({{ $user->orders->count() }} đơn)</h3>
        <div class="space-y-4">
            @forelse($user->orders as $order)
            <div class="border rounded p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold">Đơn hàng #{{ $order->id }}</p>
                        <p class="text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                        @elseif($order->status == 'shipping') bg-purple-100 text-purple-800
                        @elseif($order->status == 'delivered') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-sm text-gray-600">{{ $order->orderItems->count() }} sản phẩm</p>
                    <p class="font-bold text-lg">{{ number_format($order->total_amount) }}đ</p>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-8">Chưa có đơn hàng nào</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
