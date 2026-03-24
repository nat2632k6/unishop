@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Chi tiết sản phẩm</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Sửa sản phẩm
                </a>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Quay lại
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
                <!-- Hình ảnh -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Hình ảnh sản phẩm</h3>
                    @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                             class="w-full h-80 object-cover rounded-lg">
                    @else
                        <div class="w-full h-80 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="text-gray-500">Chưa có hình ảnh</span>
                        </div>
                    @endif
                </div>

                <!-- Thông tin -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Thông tin sản phẩm</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">ID</label>
                            <p class="text-gray-900">{{ $product->id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tên sản phẩm</label>
                            <p class="text-gray-900 font-semibold">{{ $product->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Slug</label>
                            <p class="text-gray-900">{{ $product->slug }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Danh mục</label>
                            <p class="text-gray-900">{{ $product->category->name ?? 'Chưa có danh mục' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Giá</label>
                            <p class="text-red-500 font-bold text-xl">{{ number_format($product->price) }}đ</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Số lượng trong kho</label>
                            <p class="text-gray-900">
                                <span class="font-semibold">{{ $product->stock }}</span>
                                @if($product->stock > 0)
                                    <span class="text-green-500 ml-2">Còn hàng</span>
                                @else
                                    <span class="text-red-500 ml-2">Hết hàng</span>
                                @endif
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ngày tạo</label>
                            <p class="text-gray-900">{{ $product->created_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cập nhật lần cuối</label>
                            <p class="text-gray-900">{{ $product->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mô tả -->
            @if($product->description)
                <div class="border-t border-gray-200 p-6">
                    <h3 class="text-lg font-semibold mb-4">Mô tả sản phẩm</h3>
                    <div class="text-gray-700 leading-relaxed">
                        {{ $product->description }}
                    </div>
                </div>
            @endif

            <!-- Hành động -->
            <div class="border-t border-gray-200 p-6">
                <div class="flex gap-4">
                    <a href="{{ route('admin.products.edit', $product) }}" 
                       class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                        Sửa sản phẩm
                    </a>
                    
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                          onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này? Hành động này không thể hoàn tác!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600">
                            Xóa sản phẩm
                        </button>
                    </form>
                    
                    <a href="{{ route('product.show', $product->slug) }}" target="_blank"
                       class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                        Xem trên website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection