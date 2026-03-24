@extends('admin.layout')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Chỉnh sửa banner</h1>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Tiêu đề *</label>
                <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="w-full px-3 py-2 border rounded" required>
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Mô tả</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded">{{ old('description', $banner->description) }}</textarea>
                @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Hình ảnh hiện tại</label>
                <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-64 h-40 object-cover rounded mb-2">
                <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border rounded">
                <p class="text-sm text-gray-500 mt-1">Để trống nếu không muốn thay đổi</p>
                @error('image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Danh mục</label>
                <select name="category_id" class="w-full px-3 py-2 border rounded">
                    <option value="">-- Không chọn --</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $banner->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Link</label>
                <input type="url" name="link" value="{{ old('link', $banner->link) }}" placeholder="https://..." class="w-full px-3 py-2 border rounded">
                @error('link')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Thứ tự hiển thị</label>
                <input type="number" name="order" value="{{ old('order', $banner->order) }}" class="w-full px-3 py-2 border rounded">
                @error('order')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm font-medium">Hiển thị</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-black text-white px-6 py-2 rounded hover:bg-gray-800">
                    Cập nhật
                </button>
                <a href="{{ route('admin.banners.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded hover:bg-gray-300">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
