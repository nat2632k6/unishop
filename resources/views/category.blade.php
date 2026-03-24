@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
            <nav class="text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-black">Trang chủ</a>
                <span class="mx-2">/</span>
                <span>{{ $category->name }}</span>
            </nav>
            <p class="text-gray-600 mt-2">{{ $products->count() }} sản phẩm</p>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="flex gap-8">
            <!-- Sidebar Filter -->
            <div class="w-64 bg-white rounded-lg shadow-sm p-6 h-fit">
                <h3 class="font-bold text-lg mb-6">Bộ lọc sản phẩm</h3>
                
                <!-- Phong cách -->
                <div class="mb-6">
                    <h4 class="font-semibold mb-3">Phong cách</h4>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Office</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Street Style</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Evening</span>
                        </label>
                    </div>
                </div>

                <!-- Màu sắc -->
                <div class="mb-6">
                    <h4 class="font-semibold mb-3">Màu sắc</h4>
                    <div class="grid grid-cols-4 gap-2">
                        <div class="w-8 h-8 bg-black rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                        <div class="w-8 h-8 bg-white rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                        <div class="w-8 h-8 bg-red-500 rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                        <div class="w-8 h-8 bg-blue-500 rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                        <div class="w-8 h-8 bg-green-500 rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                        <div class="w-8 h-8 bg-yellow-500 rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                        <div class="w-8 h-8 bg-purple-500 rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                        <div class="w-8 h-8 bg-pink-500 rounded-full cursor-pointer border-2 border-gray-300 hover:border-black"></div>
                    </div>
                </div>

                <!-- Loại quần áo -->
                <div class="mb-6">
                    <h4 class="font-semibold mb-3">Loại quần áo</h4>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Đầm</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Áo</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Váy</span>
                        </label>
                        <label class="flex items-center">
                            // amazonq-ignore-next-line
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Quần</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded">
                            <span class="text-sm">Jumpsuit</span>
                        </label>
                    </div>
                </div>

                <!-- Kích cỡ -->
                <div class="mb-6">
                    <h4 class="font-semibold mb-3">Kích cỡ</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['XS', 'S', 'M', 'L', 'XL'] as $size)
                            <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:border-black hover:bg-black hover:text-white size-filter" data-size="{{ $size }}">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                // amazonq-ignore-next-line
                </div>

                <!-- Nút hành động -->
                <div class="flex gap-2">
                    <button class="flex-1 bg-black text-white py-2 rounded text-sm hover:bg-gray-800">Áp dụng</button>
                    <button class="flex-1 border border-gray-300 py-2 rounded text-sm hover:bg-gray-50">Hủy</button>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="flex-1">
                <div class="grid grid-cols-4 gap-6">
                    @forelse($products as $product)
                        <div class="bg-white rounded-lg overflow-hidden group cursor-pointer product-card" onclick="window.location='{{ route('products.show', $product->slug) }}'">
                            <div class="relative overflow-hidden">
                                <!-- Hình ảnh sản phẩm -->
                                <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300x400?text=Fashion' }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300 product-image">
                                
                                    <!-- Hover overlay -->
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300">
                                    <!-- Nút MUA NGAY -->
                                    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <button class="bg-black text-white px-6 py-2 rounded-full font-semibold hover:bg-gray-800 transition-colors" onclick="event.stopPropagation(); window.location='{{ route('products.show', $product->slug) }}'">
                                            XEM CHI TIẾT
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Thông tin sản phẩm -->
                            <div class="p-4">
                                <h3 class="font-medium text-gray-900 mb-2 line-clamp-2">{{ $product->name }}</h3>
                                
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-red-500 font-bold text-lg">{{ number_format($product->price) }}đ</span>
                                </div>
                                
                                <!-- Stock status -->
                                <div class="flex items-center gap-2">
                                    @if($product->stock > 0)
                                        <span class="text-xs text-green-600 font-semibold">✓ Còn hàng</span>
                                    @else
                                        <span class="text-xs text-red-600 font-semibold">Hết hàng</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-4 text-center py-12">
                            <h3 class="text-lg font-semibold text-gray-600 mb-2">Chưa có sản phẩm nào</h3>
                            <p class="text-gray-500">Danh mục này hiện chưa có sản phẩm</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
// Size filter
document.querySelectorAll('.size-filter').forEach(btn => {
    btn.addEventListener('click', function() {
        this.classList.toggle('bg-black');
        this.classList.toggle('text-white');
    });
});
</script>

@endsection