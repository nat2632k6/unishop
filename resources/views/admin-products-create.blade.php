@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Thêm sản phẩm mới</h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
            @csrf

            <!-- Tên sản phẩm -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tên sản phẩm *</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Danh mục -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Danh mục *</label>
                <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    <option value="">Chọn danh mục</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Giá -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Giá (VNĐ) *</label>
                <input type="number" name="price" value="{{ old('price') }}" min="0" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Số tiền giảm giá -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Số tiền giảm giá (VNĐ)</label>
                <input type="number" name="discount_amount" value="{{ old('discount_amount') }}" min="0" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                @error('discount_amount')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Số lượng -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Số lượng trong kho *</label>
                <input type="number" name="stock" value="{{ old('stock') }}" min="0" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('stock')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mô tả -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Mô tả</label>
                <textarea name="description" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Hình ảnh -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Hình ảnh chính</label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                <p class="text-gray-500 text-xs mt-1">Chấp nhận: JPG, PNG, GIF. Tối đa 2MB</p>
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Hình ảnh bổ sung -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Hình ảnh bổ sung (Thumbnails)</label>
                <input type="file" name="images[]" accept="image/*" multiple 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                <p class="text-gray-500 text-xs mt-1">Chọn nhiều ảnh để hiển thị dưới dạng thumbnails. Ảnh đầu tiên sẽ là ảnh chính.</p>
                @error('images.*')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nút hành động -->
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Tạo sản phẩm
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</div>

@endsection