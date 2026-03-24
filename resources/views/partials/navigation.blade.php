<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Categories Dropdown -->
        <div class="dropdown me-3 d-none d-lg-block">
            <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-bars me-2"></i> Danh mục
            </button>
            <ul class="dropdown-menu">
                @foreach($categories ?? [] as $category)
                <li class="position-relative">
                    <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('category.show', $category->slug) }}">
                        <span>
                            <i class="fas fa-folder me-2"></i>
                            {{ $category->name }}
                        </span>
                        @if($category->slug === 'thoi-trang-nu')
                        <i class="fas fa-chevron-right"></i>
                        @endif
                    </a>
                    @if($category->slug === 'thoi-trang-nu')
                    <ul class="dropdown-menu position-absolute start-100 top-0" style="display: none;">
                        @foreach($category->subcategories ?? [] as $sub)
                        <li>
                            <a class="dropdown-item" href="{{ route('category.show', [$category->slug, 'subcategory' => $sub->slug]) }}">
                                {{ $sub->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </li>
                @endforeach
            </ul>
        </div>
        
        <style>
            .dropdown-menu li:hover > .dropdown-menu {
                display: block !important;
            }
        </style>
        
        <!-- Main Navigation -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" 
                       href="{{ route('home') }}">
                        <i class="fas fa-home me-1"></i> Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}" 
                       href="{{ route('shop') }}">
                        <i class="fas fa-store me-1"></i> Cửa hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-fire me-1"></i> Khuyến mãi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-newspaper me-1"></i> Tin tức
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-address-card me-1"></i> Liên hệ
                    </a>
                </li>
            </ul>
            
            <!-- Hotline -->
            <div class="d-flex align-items-center">
                <div class="text-white">
                    <i class="fas fa-phone-alt me-2"></i>
                    <strong>Hotline:</strong> 
                    <a href="tel:19001000" class="text-white text-decoration-none">1900 1000</a>
                </div>
            </div>
        </div>
    </div>
</nav>