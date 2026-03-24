<header class="bg-white shadow-sm">
    <div class="container py-3">
        <div class="row align-items-center">
            <!-- Logo -->
            <div class="col-lg-3 col-md-4 col-6">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <h1 class="h3 mb-0 text-primary">
                        <i class="fas fa-store me-2"></i>
                        <span class="fw-bold">UniShop</span>
                    </h1>
                    <small class="text-muted">Mua sắm thông minh</small>
                </a>
            </div>
            
            <!-- Search Bar -->
            <div class="col-lg-5 col-md-8 col-6 d-none d-md-block">
                <form action="{{ route('shop') }}" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" 
                               name="search" 
                               class="form-control rounded-start" 
                               placeholder="Tìm kiếm sản phẩm..."
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- User Actions -->
            <div class="col-lg-4 col-md-12 text-end mt-3 mt-md-0">
                <div class="d-flex justify-content-end align-items-center">
                    <!-- Wishlist -->
                    <a href="#" class="btn btn-outline-secondary me-3 position-relative">
                        <i class="fas fa-heart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            0
                        </span>
                    </a>
                    
                    <!-- Cart -->
                    <a href="#" class="btn btn-outline-secondary me-3 position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                            0
                        </span>
                    </a>
                    
                    <!-- Auth -->
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i>
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Hồ sơ</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-box me-2"></i>Đơn hàng</a></li>
                                @if(Auth::user()->isAdmin())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-cog me-2"></i>Trang Admin</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="btn-group">
                            <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                <i class="fas fa-sign-in-alt me-1"></i>Đăng nhập
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i>Đăng ký
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>