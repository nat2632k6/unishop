@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Chỉnh sửa sản phẩm</h1>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6">
            @csrf
            @method('PUT')

            <!-- Tên sản phẩm -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tên sản phẩm *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" 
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
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Số tiền giảm giá -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Số tiền giảm giá (VNĐ)</label>
                <input type="number" name="discount_amount" value="{{ old('discount_amount', $product->discount_amount) }}" min="0" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                @error('discount_amount')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Số lượng -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Số lượng trong kho *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                @error('stock')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mô tả -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Mô tả</label>
                <textarea name="description" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Hình ảnh chính -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Hình ảnh chính</label>
                @if($product->image)
                    <div class="mb-3">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-32 w-32 object-cover rounded-lg">
                    </div>
                @endif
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
                <p class="text-gray-500 text-xs mt-1">Chọn nhiều ảnh để hiển thị dưới dạng thumbnails.</p>
                @error('images.*')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Danh sách ảnh hiện tại -->
            @if($product->images->count() > 0)
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-3">Ảnh hiện tại</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($product->images as $img)
                    <div class="relative group">
                        <img src="{{ asset($img->image) }}" alt="Product image" class="w-full h-32 object-cover rounded-lg border-2 {{ $img->is_main ? 'border-blue-500' : 'border-gray-300' }}">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all rounded-lg flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
                            @if(!$img->is_main)
                            <button type="button" onclick="setMainImage({{ $img->id }})" class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg transition-colors" title="Đặt làm ảnh chính">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path></svg>
                            </button>
                            @endif
                            <button type="button" onclick="deleteImage({{ $img->id }})" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition-colors" title="Xóa">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            </button>
                        </div>
                        @if($img->is_main)
                        <div class="absolute top-2 right-2 bg-blue-500 text-white px-2 py-1 rounded text-xs font-bold">Chính</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Nút hành động -->
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Cập nhật sản phẩm
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function setMainImage(imageId) {
    if (!confirm('Bạn chắc chắn muốn đặt ảnh này làm ảnh chính?')) return;
    
    fetch(`/product-images/${imageId}/set-main`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            location.reload();
        } else {
            alert(d.message);
        }
    })
    .catch(e => alert('Có lỗi xảy ra!'));
}

function deleteImage(imageId) {
    if (!confirm('Bạn chắc chắn muốn xóa ảnh này?')) return;
    
    fetch('/product-images/delete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({image_id: imageId})
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            location.reload();
        } else {
            alert(d.message);
        }
    })
    .catch(e => alert('Có lỗi xảy ra!'));
}
</script>

@endsection
