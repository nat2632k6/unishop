<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO Meta Tags -->
    <title>@yield('title', 'UniShop - Cửa hàng thời trang trực tuyến')</title>
    <meta name="description" content="@yield('description', 'UniShop - Cửa hàng thời trang trực tuyến với đa dạng sản phẩm thời trang nam, nữ, trẻ em và nước hoa cao cấp. Giá cả hợp lý, giao hàng nhanh chóng.')">
    <meta name="keywords" content="@yield('keywords', 'thời trang, quần áo, thời trang nam, thời trang nữ, trẻ em, nước hoa, mua sắm online')">
    <meta name="author" content="UniShop">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', 'UniShop - Cửa hàng thời trang trực tuyến')">
    <meta property="og:description" content="@yield('og_description', 'UniShop - Cửa hàng thời trang trực tuyến với đa dạng sản phẩm chất lượng cao')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:site_name" content="UniShop">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('twitter_title', 'UniShop - Cửa hàng thời trang trực tuyến')">
    <meta name="twitter:description" content="@yield('twitter_description', 'UniShop - Cửa hàng thời trang trực tuyến với đa dạng sản phẩm chất lượng cao')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/og-image.jpg'))">
    
    @stack('structured-data')
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-2xl font-bold text-black">
                    UniShop
                </a>
                
                <!-- Navigation (Center) -->
                <nav class="hidden md:flex space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-black">Trang chủ</a>
                    <a href="{{ route('category.show', 'thoi-trang-nam') }}" class="text-gray-700 hover:text-black">Thời trang Nam</a>
                    <div class="relative group">
                        <a href="{{ route('category.show', 'thoi-trang-nu') }}" class="text-gray-700 hover:text-black">Thời trang Nữ</a>
                        <div class="absolute left-0 mt-0 w-40 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="{{ route('category.show', 'thoi-trang-nu') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-t-lg">Tất cả</a>
                            <a href="{{ route('category.show', ['thoi-trang-nu', 'subcategory' => 'vay']) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Váy</a>
                            <a href="{{ route('category.show', ['thoi-trang-nu', 'subcategory' => 'ao']) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Áo</a>
                            <a href="{{ route('category.show', ['thoi-trang-nu', 'subcategory' => 'quan']) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-b-lg">Quần</a>
                        </div>
                    </div>
                    <a href="{{ route('category.show', 'tre-em') }}" class="text-gray-700 hover:text-black">Trẻ em</a>
                    <a href="{{ route('category.show', 'nuoc-hoa') }}" class="text-gray-700 hover:text-black">Nước hoa</a>
                </nav>
                
                <!-- Search & Cart & Auth (Right) -->
                <div class="flex items-center space-x-4">
                    <!-- Search Bar -->
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        <input type="text" 
                               name="search" 
                               placeholder="Tìm kiếm..."
                               value="{{ request('search') }}"
                               class="w-48 px-3 py-2 pl-8 border border-gray-300 rounded-lg focus:outline-none focus:border-black text-sm">
                        <div class="absolute left-2 top-1/2 transform -translate-y-1/2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </form>
                    
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative">
                        <svg class="w-6 h-6 text-gray-700 hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.68 4.32a1 1 0 00.95 1.68h9.46a1 1 0 00.95-1.68L15 13M9 19a2 2 0 100 4 2 2 0 000-4zm8 0a2 2 0 100 4 2 2 0 000-4z"></path>
                        </svg>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            @if(auth()->check())
                                {{ \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') }}
                            @else
                                {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                            @endif
                        </span>
                    </a>
                    
                    @auth
                    <!-- Wishlist -->
                    <a href="{{ route('wishlist.index') }}" class="relative">
                        <svg class="w-6 h-6 text-gray-700 hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </a>
                    
                    <!-- Notifications -->
                    <a href="{{ route('notifications.index') }}" class="relative">
                        <svg class="w-6 h-6 text-gray-700 hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        @php
                            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                        @endphp
                        @if($unreadCount > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                        @endif
                    </a>
                    @endauth
                    
                    <!-- Auth -->
                    @auth
                        <div class="relative">
                            <button onclick="toggleUserMenu()" class="flex items-center space-x-2 text-gray-700 hover:text-black">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                            <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Thông tin cá nhân
                                    </div>
                                </a>
                                <a href="{{ route('my-orders.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                        Đơn hàng của tôi
                                    </div>
                                </a>
                                <hr class="my-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                            </svg>
                                            Đăng xuất
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-black">Đăng nhập</a>
                            <a href="{{ route('register') }}" class="text-gray-700 hover:text-black">Đăng ký</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')
    
    @include('partials.chat-widget')
    
    <script>
    function toggleUserMenu() {
        const menu = document.getElementById('userMenu');
        menu.classList.toggle('hidden');
    }
    
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('userMenu');
        const button = event.target.closest('button[onclick="toggleUserMenu()"]');
        if (!button && menu && !menu.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });
    </script>
</body>
</html>
