@extends('admin.layout')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Quản lý mã giảm giá</h1>
        <a href="{{ route('admin.coupons.create') }}" class="bg-black text-white px-4 py-2 rounded hover:bg-gray-800">
            Tạo mã mới
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mã</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loại</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giá trị</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đơn tối thiểu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sử dụng</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thời gian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($coupons as $coupon)
                <tr>
                    <td class="px-6 py-4 font-bold">{{ $coupon->code }}</td>
                    <td class="px-6 py-4">
                        @if($coupon->type === 'fixed')
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Cố định</span>
                        @else
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Phần trăm</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($coupon->type === 'fixed')
                            {{ number_format($coupon->value) }}đ
                        @else
                            {{ $coupon->value }}%
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ number_format($coupon->min_order ?? 0) }}đ</td>
                    <td class="px-6 py-4">{{ $coupon->used_count }}/{{ $coupon->usage_limit ?? '∞' }}</td>
                    <td class="px-6 py-4 text-sm">
                        {{ $coupon->start_date->format('d/m/Y') }}<br>
                        {{ $coupon->end_date->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded text-xs {{ $coupon->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $coupon->is_active ? 'Hoạt động' : 'Tắt' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-blue-600 hover:underline">Sửa</a>
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Xác nhận xóa?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">Chưa có mã giảm giá nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $coupons->links() }}
    </div>
</div>
@endsection
