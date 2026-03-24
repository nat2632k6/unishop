@extends('layouts.app')

@section('content')

{{-- HERO SLIDER --}}
<section class="relative mb-10 overflow-hidden rounded-lg h-96 group" id="bannerSlider">
    <!-- Slides -->
    <div class="relative h-full">
        @if($banners->count() > 0)
            @foreach($banners as $index => $banner)
            <div class="slide absolute inset-0 transition-opacity duration-700 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
                <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center text-white">
                        <h1 class="text-6xl font-bold mb-4 drop-shadow-2xl">{{ $banner->title }}</h1>
                        @if($banner->description)
                        <p class="text-2xl mb-6 drop-shadow-xl">{{ $banner->description }}</p>
                        @endif
                        @if($banner->link)
                        <a href="{{ $banner->link }}" class="bg-white text-black px-8 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
                            Xem ngay
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <!-- Default slides if no banners -->
            <div class="slide absolute inset-0 transition-opacity duration-700 opacity-100">
                <img src="{{ asset('images/banner1.jpg') }}" alt="Banner 1" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center text-white">
                        <h1 class="text-6xl font-bold mb-4 drop-shadow-2xl">UniShop</h1>
                        <p class="text-2xl mb-6 drop-shadow-xl">Thời trang Nam – Nữ – Trẻ em</p>
                        <a href="{{ route('home') }}" class="bg-white text-black px-8 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
                            Mua sắm ngay
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    @if($banners->count() > 1)
    <!-- Previous Button -->
    <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-black p-3 rounded-full transition z-10">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    
    <!-- Next Button -->
    <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-black p-3 rounded-full transition z-10">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>
    
    <!-- Dot Indicators -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10">
        @foreach($banners as $index => $banner)
        <button onclick="goToSlide({{ $index }})" class="dot w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-white/50' }} transition"></button>
        @endforeach
    </div>
    @endif
</section>

<script>
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');

if (slides.length > 0) {
    let currentSlide = 0;
    let autoSlideInterval;
    const slider = document.getElementById('bannerSlider');

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.style.opacity = i === index ? '1' : '0';
        });
        dots.forEach((dot, i) => {
            dot.style.backgroundColor = i === index ? 'white' : 'rgba(255, 255, 255, 0.5)';
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    window.prevSlide = function() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }

    window.nextSlide = nextSlide;

    window.goToSlide = function(index) {
        currentSlide = index;
        showSlide(currentSlide);
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, 2500);
    }

    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    startAutoSlide();
    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);
}
</script>

{{-- CATEGORY --}}
<section class="mb-12">
    <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Danh mục nổi bật</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($categories as $category)
            <a href="{{ route('category.show', $category->slug) }}"
               class="bg-white border border-gray-200 shadow-lg rounded-lg p-6 text-center hover:shadow-xl hover:border-blue-400 transform hover:-translate-y-1 transition duration-300 group">
                <div class="w-20 h-20 mx-auto mb-4 flex items-center justify-center rounded-full group-hover:scale-110 transition-transform duration-300">
                    @if($category->slug == 'thoi-trang-nam')
                        <div class="w-full h-full bg-gradient-to-br from-amber-100 to-yellow-200 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-amber-800" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2z"/>
                            </svg>
                        </div>
                    @elseif($category->slug == 'thoi-trang-nu')
                        <div class="w-full h-full bg-gradient-to-br from-orange-100 to-amber-200 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-orange-800" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm4 16.5V9.5c0-.8-.7-1.5-1.5-1.5h-5C8.7 8 8 8.7 8 9.5v9c0 .8.7 1.5 1.5 1.5S11 19.3 11 18.5V14h2v4.5c0 .8.7 1.5 1.5 1.5s1.5-.7 1.5-1.5z"/>
                            </svg>
                        </div>
                    @elseif($category->slug == 'tre-em')
                        <div class="w-full h-full bg-gradient-to-br from-yellow-100 to-orange-200 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-yellow-800" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                            </svg>
                        </div>
                    @elseif($category->slug == 'nuoc-hoa')
                        <div class="w-full h-full bg-gradient-to-br from-stone-100 to-amber-200 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-stone-800" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 3v1H8c-.55 0-1 .45-1 1v1c0 .55.45 1 1 1h8c.55 0 1-.45 1-1V5c0-.55-.45-1-1-1h-1V3c0-.55-.45-1-1-1h-4c-.55 0-1 .45-1 1zm2 3h2v8h-2V6zm-3 2v8c0 1.1.9 2 2 2h4c1.1 0 2-.9 2-2V8h-8z"/>
                            </svg>
                        </div>
                    @endif
                </div>
                <h3 class="text-lg font-semibold text-gray-800 group-hover:text-blue-600">{{ $category->name }}</h3>
                <p class="text-sm text-gray-500 mt-1">
                    @if($category->slug == 'thoi-trang-nam')
                        Áo, quần, phụ kiện nam
                    @elseif($category->slug == 'thoi-trang-nu')
                        Váy, áo, quần nữ thời trang
                    @elseif($category->slug == 'tre-em')
                        Thời trang cho bé yêu
                    @elseif($category->slug == 'nuoc-hoa')
                        Nước hoa cao cấp
                    @endif
                </p>
            </a>
        @empty
            <div class="col-span-4 text-center py-8">
                <p class="text-gray-500">Chưa có danh mục nào</p>
            </div>
        @endforelse
    </div>
</section>

{{-- BEST SELLING PRODUCTS --}}
<section class="mb-12">
    <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Sản phẩm bán chạy</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($bestSellingProducts as $product)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transform hover:-translate-y-1 transition duration-300 group">
                <div class="relative h-80">
                    <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300x400/f8f9fa/6c757d?text=' . urlencode($product->name) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                    
                    <div class="absolute top-2 right-2">
                        <span class="bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-semibold">Bán chạy</span>
                    </div>
                    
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
                            <p class="text-sm text-green-600 font-semibold">Đã bán {{ $product->total_sold }}</p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('product.show', $product->slug) }}"
                           class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 rounded-lg transition duration-300 text-sm">
                            Xem chi tiết
                        </a>
                        
                        <button onclick="addToCartFromHome({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'https://via.placeholder.com/300x400/f8f9fa/6c757d?text={{ urlencode($product->name) }}')"
                                class="bg-black hover:bg-gray-800 text-white px-4 py-2 rounded-lg transition duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-8">
                <p class="text-gray-500">Chưa có sản phẩm bán chạy nào</p>
            </div>
        @endforelse
    </div>
</section>

{{-- LATEST PRODUCTS --}}
<section class="mb-12">
    <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Sản phẩm mới</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($latestProducts as $product)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transform hover:-translate-y-1 transition duration-300 group">
                <div class="relative h-80">
                    <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/300x400/f8f9fa/6c757d?text=' . urlencode($product->name) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                    
                    <div class="absolute top-2 right-2">
                        <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-semibold">Mới</span>
                    </div>
                    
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
                        
                        <button onclick="addToCartFromHome({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 'https://via.placeholder.com/300x400/f8f9fa/6c757d?text={{ urlencode($product->name) }}')"
                                class="bg-black hover:bg-gray-800 text-white px-4 py-2 rounded-lg transition duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-8">
                <p class="text-gray-500">Chưa có sản phẩm nào</p>
            </div>
        @endforelse
    </div>

    @if($latestProducts->count() > 0)
        <div class="text-center mt-8">
            <a href="{{ route('products') }}"
               class="inline-block bg-black hover:bg-gray-800 text-white px-8 py-3 rounded-lg transition duration-300">
                Xem tất cả sản phẩm
            </a>
        </div>
    @endif
</section>

<script>
function addToCartFromHome(productId, name, price, image) {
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
            image: image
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
