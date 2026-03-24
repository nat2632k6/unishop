@extends('layouts.app')

@section('title', 'Tất cả sản phẩm - UniShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-center">Tất cả sản phẩm</h1>

    <!-- Filter Bar -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-8">
        <form method="GET" action="{{ route('products') }}" class="flex flex-wrap gap-4 items-end">
            <!-- Search -->
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium mb-1">Tìm kiếm</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tên sản phẩm..." class="w-full px-3 py-2 border rounded-lg text-sm">
            </div>

            <!-- Category -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-medium mb-1">Danh mục</label>
                <select name="category" class="w-full px-3 py-2 border rounded-lg text-sm">
                    <option value="">Tất cả</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Price Range -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-medium mb-1">Giá từ</label>
                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full px-3 py-2 border rounded-lg text-sm">
            </div>

            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-medium mb-1">Giá đến</label>
                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="10,000,000" class="w-full px-3 py-2 border rounded-lg text-sm">
            </div>

            <!-- Sort -->
            <div class="flex-1 min-w-[150px]">
                <label class="block text-sm font-medium mb-1">Sắp xếp</label>
                <select name="sort" class="w-full px-3 py-2 border rounded-lg text-sm">
                    <option value="">Mới nhất</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Tên A-Z</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800 transition">
                    Lọc
                </button>
                <a href="{{ route('products') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                    Xóa
                </a>
            </div>
        </form>
    </div>

    <!-- Products Count -->
    <div class="mb-6 text-center">
        <p class="text-gray-600">Hiển thị <strong>{{ $products->count() }}</strong> / <strong>{{ $products->total() }}</strong> sản phẩm</p>
    </div>

    <!-- Products Grid (Same as Home) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transform hover:-translate-y-1 transition duration-300 group">
                <div class="relative h-80">
                    <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300x400/f8f9fa/6c757d?text=' . urlencode($product->name) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                    
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300">
                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <a href="{{ route('product.show', $product->slug) }}"
                               class="bg-white text-black px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2 h-12">{{ $product->name }}</h3>
                    
                    @if($product->category)
                        <p class="text-sm text-gray-500 mb-2">{{ $product->category->name }}</p>
                    @endif

                    <div class="flex items-center justify-between mb-3">
                        <div>
                            @php
                                $finalPrice = $product->price - ($product->discount_amount ?? 0);
                            @endphp
                            <p class="text-red-500 font-bold text-lg">{{ number_format($finalPrice) }} đ</p>
                            @if($product->discount_amount > 0)
                                <p class="text-gray-400 line-through text-sm">{{ number_format($product->price) }} đ</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('product.show', $product->slug) }}"
                           class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 rounded-lg transition duration-300 text-sm">
                            Xem chi tiết
                        </a>
                        
                        <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ $product->image ? asset($product->image) : '' }}')"
                                class="bg-black hover:bg-gray-800 text-white px-4 py-2 rounded-lg transition duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-12">
                <p class="text-gray-500 text-lg">Không tìm thấy sản phẩm nào</p>
                <a href="{{ route('products') }}" class="text-blue-600 hover:underline mt-2 inline-block">Xóa bộ lọc</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        {{ $products->links() }}
    </div>
</div>

<script>
function addToCart(productId, name, price, image) {
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            name: name,
            price: price,
            image: image,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra!');
    });
}
</script>
@endsection
