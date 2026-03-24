@extends('layouts.app')

@section('title', 'UniShop - Trang chủ')

@section('content')
    <!-- Hero Section with Carousel -->
    <section class="relative overflow-hidden">
        <div class="glide hero-slider">
            <div class="glide__track" data-glide-el="track">
                <ul class="glide__slides">
                    @foreach($banners as $banner)
                    <li class="glide__slide">
                        <div class="relative h-[500px] md:h-[600px]">
                            <img src="{{ asset('storage/' . $banner->image) }}" 
                                 alt="{{ $banner->title }}" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
                            <div class="absolute inset-0 flex items-center">
                                <div class="container mx-auto px-4">
                                    <div class="max-w-2xl">
                                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 animate-fade-in">
                                            {{ $banner->title }}
                                        </h2>
                                        <p class="text-xl text-gray-200 mb-8 animate-fade-in animation-delay-200">
                                            {{ $banner->description }}
                                        </p>
                                        <a href="{{ $banner->link ?? route('shop') }}" 
                                           class="btn-primary inline-flex items-center animate-fade-in animation-delay-400">
                                            Mua ngay
                                            <i class="fas fa-arrow-right ml-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            
            <!-- Navigation arrows -->
            <div class="glide__arrows" data-glide-el="controls">
                <button class="glide__arrow glide__arrow--left absolute left-4 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full hover:bg-white/30 transition-colors">
                    <i class="fas fa-chevron-left text-white"></i>
                </button>
                <button class="glide__arrow glide__arrow--right absolute right-4 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full hover:bg-white/30 transition-colors">
                    <i class="fas fa-chevron-right text-white"></i>
                </button>
            </div>
            
            <!-- Bullets -->
            <div class="glide__bullets absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2" data-glide-el="controls[nav]">
                @foreach($banners as $index => $banner)
                <button class="glide__bullet w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-colors" data-glide-dir="={{ $index }}"></button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-12 bg-gradient-to-b from-white to-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Free Shipping -->
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-200 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-shipping-fast text-black text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Miễn phí vận chuyển</h3>
                    <p class="text-gray-600">Cho đơn hàng từ 500K</p>
                </div>
                
                <!-- Returns -->
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-sync-alt text-black text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Đổi trả 30 ngày</h3>
                    <p class="text-gray-600">Hoàn tiền 100%</p>
                </div>
                
                <!-- Secure Payment -->
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-lock text-black text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Thanh toán an toàn</h3>
                    <p class="text-gray-600">Bảo mật SSL 256-bit</p>
                </div>
                
                <!-- Support -->
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-headset text-black text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Hỗ trợ 24/7</h3>
                    <p class="text-gray-600">Tư vấn nhiệt tình</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Sản Phẩm Nổi Bật</h2>
                    <p class="text-gray-600">Những sản phẩm được yêu thích nhất</p>
                </div>
                <a href="{{ route('shop') }}" class="btn-outline flex items-center">
                    Xem tất cả
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Danh Mục Phổ Biến</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Khám phá các danh mục sản phẩm đa dạng tại UniShop</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}" 
                   class="category-card group">
                    <div class="p-6 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-200 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:from-primary-200 group-hover:to-primary-300 transition-all duration-300">
                            <i class="fas fa-{{ $category->icon ?? 'box' }} text-black text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-1 group-hover:text-primary-600 transition-colors">
                            {{ $category->name }}
                        </h4>
                        <p class="text-sm text-gray-500">{{ $category->products_count ?? 0 }} sản phẩm</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- New Arrivals -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Sản Phẩm Mới</h2>
                    <p class="text-gray-600">Cập nhật những sản phẩm mới nhất</p>
                </div>
                <a href="{{ route('shop', ['sort' => 'newest']) }}" class="btn-outline flex items-center">
                    Xem tất cả
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($newProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <!-- Promo Banner -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary-600 via-primary-700 to-primary-800 p-8 md:p-12">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold mb-4">
                        Khuyến mãi đặc biệt
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
                        Giảm giá lên đến <span class="text-yellow-300">50%</span>
                    </h2>
                    <p class="text-xl text-primary-100 mb-8">
                        Chỉ trong tháng này! Cơ hội mua sắm với giá tốt nhất năm.
                    </p>
                    
                    <!-- Countdown -->
                    <div class="flex space-x-4 mb-8">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mb-2">
                                <span class="text-2xl font-bold text-white" id="days">00</span>
                            </div>
                            <span class="text-sm text-primary-200">Ngày</span>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mb-2">
                                <span class="text-2xl font-bold text-white" id="hours">00</span>
                            </div>
                            <span class="text-sm text-primary-200">Giờ</span>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mb-2">
                                <span class="text-2xl font-bold text-white" id="minutes">00</span>
                            </div>
                            <span class="text-sm text-primary-200">Phút</span>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mb-2">
                                <span class="text-2xl font-bold text-white" id="seconds">00</span>
                            </div>
                            <span class="text-sm text-primary-200">Giây</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('shop') }}" class="btn-primary inline-flex items-center bg-white text-primary-600 hover:bg-gray-100">
                        Mua ngay
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
                
                <!-- Decorative Elements -->
                <div class="absolute right-0 top-0 bottom-0 w-1/3 hidden lg:block">
                    <div class="absolute inset-0 bg-gradient-to-l from-primary-600 to-transparent"></div>
                    <div class="absolute right-0 top-1/2 transform -translate-y-1/2 w-64 h-64 bg-white/10 rounded-full animate-pulse"></div>
                    <div class="absolute right-12 top-1/4 w-32 h-32 bg-white/5 rounded-full animate-pulse animation-delay-1000"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Sellers -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Bán Chạy Nhất</h2>
                    <p class="text-gray-600">Sản phẩm được khách hàng yêu thích</p>
                </div>
                <a href="{{ route('shop', ['sort' => 'sold']) }}" class="btn-outline flex items-center">
                    Xem tất cả
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($bestSellerProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto text-center">
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 md:p-12 shadow-lg">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary-100 to-primary-200 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-envelope-open-text text-primary-600 text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Đăng Ký Nhận Tin</h2>
                    <p class="text-gray-600 mb-8">
                        Nhận thông tin khuyến mãi và cập nhật sản phẩm mới nhất từ UniShop
                    </p>
                    
                    <form action="#" method="POST" class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                        @csrf
                        <input type="email" 
                               name="email" 
                               class="form-input flex-grow" 
                               placeholder="Email của bạn"
                               required>
                        <button type="submit" class="btn-primary whitespace-nowrap">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Đăng ký
                        </button>
                    </form>
                    
                    <p class="text-sm text-gray-500 mt-4">
                        Chúng tôi tôn trọng quyền riêng tư của bạn. Không spam.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Glide Carousel
        new Glide('.hero-slider', {
            type: 'carousel',
            startAt: 0,
            perView: 1,
            autoplay: 3000,
            hoverpause: true,
            animationDuration: 800,
            animationTimingFunc: 'cubic-bezier(0.165, 0.840, 0.440, 1.000)'
        }).mount();
        
        // Countdown Timer
        function updateCountdown() {
            const now = new Date();
            const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);
            endOfMonth.setHours(23, 59, 59, 999);
            
            const diff = endOfMonth - now;
            
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('days').textContent = days.toString().padStart(2, '0');
            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
        }
        
        setInterval(updateCountdown, 1000);
        updateCountdown();
        
        // Add to cart with animation
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const button = this;
                
                // Add loading state
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Đang thêm...';
                button.disabled = true;
                
                // Simulate API call
                setTimeout(() => {
                    // Reset button
                    button.innerHTML = originalText;
                    button.disabled = false;
                    
                    // Show success notification
                    const notification = document.createElement('div');
                    notification.className = 'fixed top-4 right-4 px-6 py-3 bg-green-500 text-white rounded-lg shadow-lg z-50 animate-slide-up';
                    notification.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3"></i>
                            <span>Đã thêm vào giỏ hàng!</span>
                        </div>
                    `;
                    
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.remove();
                    }, 3000);
                    
                    // Update cart count
                    const cartCount = document.querySelector('.fa-shopping-cart').parentElement.querySelector('span');
                    if (cartCount) {
                        const currentCount = parseInt(cartCount.textContent);
                        cartCount.textContent = currentCount + 1;
                        
                        // Add animation to cart icon
                        const cartIcon = document.querySelector('.fa-shopping-cart').parentElement;
                        cartIcon.classList.add('animate-bounce-slow');
                        setTimeout(() => {
                            cartIcon.classList.remove('animate-bounce-slow');
                        }, 1000);
                    }
                }, 500);
            });
        });
        
        // Product card hover effect
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            const quickView = card.querySelector('.quick-view');
            
            if (quickView) {
                card.addEventListener('mouseenter', () => {
                    quickView.classList.remove('opacity-0', 'translate-y-4');
                    quickView.classList.add('opacity-100', 'translate-y-0');
                });
                
                card.addEventListener('mouseleave', () => {
                    quickView.classList.remove('opacity-100', 'translate-y-0');
                    quickView.classList.add('opacity-0', 'translate-y-4');
                });
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    .animation-delay-200 {
        animation-delay: 200ms;
    }
    
    .animation-delay-400 {
        animation-delay: 400ms;
    }
    
    .animation-delay-1000 {
        animation-delay: 1000ms;
    }
    
    .product-image {
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .quick-view {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Glide custom styles */
    .glide__arrow {
        transition: all 0.3s ease;
    }
    
    .glide__arrow:hover {
        transform: translateY(-50%) scale(1.1);
    }
    
    .glide__bullet {
        transition: all 0.3s ease;
    }
    
    .glide__bullet.glide__bullet--active {
        background-color: white;
        transform: scale(1.2);
    }
</style>
@endpush