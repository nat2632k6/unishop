@extends('layouts.app')

@section('content')

<!-- Banner Slider -->
@if($banners->count() > 0)
<section class="relative overflow-hidden mb-8">
    <div class="banner-slider relative" id="bannerSlider">
        <div class="banner-track flex transition-transform duration-500 ease-in-out">
            @foreach($banners as $banner)
            <div class="banner-slide min-w-full relative">
                <div class="relative h-[400px] md:h-[500px]">
                    @php
                        $bannerImage = $banner->image;
                        // Banner được lưu trong storage/app/public, sử dụng Storage::url()
                        $imageUrl = \Illuminate\Support\Facades\Storage::url($bannerImage);
                    @endphp
                    <img src="{{ $imageUrl }}" 
                         alt="{{ $banner->title }}" 
                         class="w-full h-full object-cover"
                         onerror="this.src='https://via.placeholder.com/800x500/f8f9fa/6c757d?text=Banner'">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="container mx-auto px-4 text-center">
                            <div class="max-w-2xl mx-auto">
                                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
                                    {{ $banner->title }}
                                </h2>
                                <p class="text-xl text-gray-200 mb-6">
                                    {{ $banner->description }}
                                </p>
                                @if($banner->link)
                                <a href="{{ $banner->link }}" 
                                   class="inline-flex items-center bg-white text-black px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                    Khám phá ngay
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Nút trái/phải -->
        @if($banners->count() > 1)
        <button onclick="prevSlide()" class="absolute left-4 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full hover:bg-white/30 transition-colors z-10">
            <svg class="w-6 h-6 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button onclick="nextSlide()" class="absolute right-4 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full hover:bg-white/30 transition-colors z-10">
            <svg class="w-6 h-6 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
        
        <!-- Dot indicators -->
        <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
            @foreach($banners as $index => $banner)
            <button onclick="goToSlide({{ $index }})" 
                    class="dot w-3 h-3 rounded-full transition-all {{ $index === 0 ? 'bg-white w-8' : 'bg-white/50' }}"></button>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

<div class="container mx-auto px-4 py-8">
    
    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-black">Trang chủ</a> / 
        <span class="text-black font-medium">{{ $category->name }}</span>
    </div>

    <!-- Tiêu đề danh mục -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
        <p class="text-gray-600">{{ $products->count() }} sản phẩm</p>
    </div>

    <!-- Danh sách danh mục con cho thời trang nữ -->
    @if($category->slug === 'thoi-trang-nu' && $subcategories->count() > 0)
    <div class="mb-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-800">Danh mục</h3>
        <div class="grid grid-cols-3 gap-4">
            <a href="{{ route('category.show', $category->slug) }}" 
               class="p-4 rounded-lg border-2 text-center transition-all {{ !request('subcategory') ? 'bg-black text-white border-black' : 'border-gray-300 text-gray-700 hover:border-black' }}">
                Tất cả
            </a>
            @foreach($subcategories as $sub)
            <a href="{{ route('category.show', [$category->slug, 'subcategory' => $sub->slug]) }}" 
               class="p-4 rounded-lg border-2 text-center transition-all {{ request('subcategory') === $sub->slug ? 'bg-black text-white border-black' : 'border-gray-300 text-gray-700 hover:border-black' }}">
                {{ $sub->name }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Grid sản phẩm -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow group">
                <div class="relative h-64">
                    <!-- Ảnh sản phẩm -->
                    @php
                        $mainImage = $product->mainImage ? $product->mainImage->image : $product->image;
                        // Nếu đường dẫn không bắt đầu với /, thêm / vào đầu
                        if ($mainImage && !str_starts_with($mainImage, '/')) {
                            $mainImage = '/' . $mainImage;
                        }
                    @endphp
                    <img src="{{ $mainImage ? asset($mainImage) : 'https://via.placeholder.com/300x400/f8f9fa/6c757d?text=No+Image' }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    
                    <!-- Nhãn giảm giá -->
                    @if($product->discount_amount > 0)
                        @php
                            $discountPercent = round(($product->discount_amount / $product->price) * 100);
                        @endphp
                        <div class="absolute top-2 left-2">
                            <span class="bg-red-500 text-white px-2 py-1 text-xs font-bold rounded">-{{ $discountPercent }}%</span>
                        </div>
                    @endif
                </div>
                
                <div class="p-4">
                    <!-- Tên sản phẩm -->
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 h-12">{{ $product->name }}</h3>
                    
                    <!-- Giá -->
                    <div class="mb-3">
                        @php
                            $finalPrice = $product->price - ($product->discount_amount ?? 0);
                        @endphp
                        <span class="text-red-600 font-bold text-lg">{{ number_format($finalPrice) }}₫</span>
                        @if($product->discount_amount > 0)
                            <span class="text-gray-400 line-through text-sm ml-2">{{ number_format($product->price) }}₫</span>
                        @endif
                    </div>
                    
                    <!-- Nút thêm vào giỏ hàng -->
                    <div class="flex gap-2">
                        <a href="{{ route('product.show', $product->slug) }}"
                           class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 rounded-lg transition duration-300 text-sm">
                            Xem chi tiết
                        </a>
                        
                        <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})"
                                class="bg-black hover:bg-gray-800 text-white px-4 py-2 rounded-lg transition duration-300">
                            <!-- Icon giỏ hàng -->
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-8">
                <p class="text-gray-500">Chưa có sản phẩm nào trong danh mục này</p>
            </div>
        @endforelse
    </div>

</div>

<script>
let currentSlide = 0;
let autoSlideInterval;
const totalSlides = {{ $banners->count() }};

function updateSlider() {
    const track = document.querySelector('.banner-track');
    const dots = document.querySelectorAll('.dot');
    
    if (track) {
        track.style.transform = `translateX(-${currentSlide * 100}%)`;
    }
    
    dots.forEach((dot, index) => {
        if (index === currentSlide) {
            dot.classList.add('bg-white', 'w-8');
            dot.classList.remove('bg-white/50');
        } else {
            dot.classList.remove('bg-white', 'w-8');
            dot.classList.add('bg-white/50');
        }
    });
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateSlider();
    resetAutoSlide();
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateSlider();
    resetAutoSlide();
}

function goToSlide(index) {
    currentSlide = index;
    updateSlider();
    resetAutoSlide();
}

function startAutoSlide() {
    if (totalSlides > 1) {
        autoSlideInterval = setInterval(nextSlide, 2500);
    }
}

function stopAutoSlide() {
    clearInterval(autoSlideInterval);
}

function resetAutoSlide() {
    stopAutoSlide();
    startAutoSlide();
}

// Khởi động auto slide
startAutoSlide();

// Dừng khi hover
const slider = document.getElementById('bannerSlider');
if (slider) {
    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);
}

function addToCart(productId, name, price) {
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
            image: `https://via.placeholder.com/300x400/f8f9fa/6c757d?text=${encodeURIComponent(name)}`
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            // Cập nhật số lượng giỏ hàng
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