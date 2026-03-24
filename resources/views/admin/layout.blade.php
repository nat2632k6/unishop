<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - UniShop')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-link { transition: all 0.2s; }
        .sidebar-link:hover { padding-left: 2rem; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 flex-shrink-0 flex flex-col">
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-800">UniShop Admin</h1>
                <p class="text-xs text-gray-500 mt-1">Quản trị hệ thống</p>
            </div>
            <nav class="p-4 flex-1">
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">📦</span>
                        <span>Đơn hàng</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.products.*') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">🛍️</span>
                        <span>Sản phẩm</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">📋</span>
                        <span>Danh mục</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.users.*') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">👥</span>
                        <span>Khách hàng</span>
                    </a>
                    <a href="{{ route('admin.coupons.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.coupons.*') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">🎫</span>
                        <span>Mã giảm giá</span>
                    </a>
                    <a href="{{ route('admin.banners.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.banners.*') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">🖼️</span>
                        <span>Banner</span>
                    </a>
                    <a href="{{ route('admin.revenue.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.revenue.*') ? 'bg-gray-100 font-medium' : '' }}">
                        <span class="text-lg">💰</span>
                        <span>Doanh thu</span>
                    </a>
                </div>
            </nav>
            
            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('home') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
                    <span class="text-lg">🏠</span>
                    <span>Về trang chủ</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 w-full text-left">
                        <span class="text-lg">🚪</span>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200">
                <div class="px-8 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800">@yield('page-title')</h2>
                        <p class="text-sm text-gray-500 mt-1">@yield('page-description')</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">Administrator</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-600 font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-8">
                @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                    <p class="font-medium">✓ {{ session('success') }}</p>
                </div>
                @endif

                @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                    <p class="font-medium">✗ {{ session('error') }}</p>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
