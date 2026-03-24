@extends('admin.layout')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Tạo mã giảm giá mới</h1>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form action="{{ route('admin.coupons.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Mã giảm giá</label>
                <input type="text" name="code" value="{{ old('code') }}" class="w-full px-3 py-2 border rounded" required>
                @error('code')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Loại giảm giá</label>
                <select name="type" class="w-full px-3 py-2 border rounded" required>
                    <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Cố định (VNĐ)</option>
                    <option value="percent" {{ old('type') === 'percent' ? 'selected' : '' }}>Phần trăm (%)</option>
                </select>
                @error('type')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Giá trị</label>
                <input type="number" name="value" value="{{ old('value') }}" class="w-full px-3 py-2 border rounded" required>
                @error('value')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Đơn hàng tối thiểu (VNĐ)</label>
                <input type="number" name="min_order" value="{{ old('min_order', 0) }}" class="w-full px-3 py-2 border rounded">
                @error('min_order')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Giới hạn sử dụng (để trống = không giới hạn)</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" class="w-full px-3 py-2 border rounded">
                @error('usage_limit')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Ngày bắt đầu</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" class="w-full px-3 py-2 border rounded" required>
                    @error('start_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Ngày kết thúc</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full px-3 py-2 border rounded" required>
                    @error('end_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm font-medium">Kích hoạt ngay</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-black text-white px-6 py-2 rounded hover:bg-gray-800">
                    Tạo mã
                </button>
                <a href="{{ route('admin.coupons.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded hover:bg-gray-300">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
