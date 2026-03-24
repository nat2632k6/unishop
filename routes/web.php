<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminRevenueController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminBannerController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\AdminCouponController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\MyOrderController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Product Image routes
Route::post('/product-images/upload', [ProductImageController::class, 'upload'])->middleware('auth', 'admin');
Route::post('/product-images/{image}/set-main', [ProductImageController::class, 'setMain'])->middleware('auth', 'admin');
Route::post('/product-images/delete', [ProductImageController::class, 'delete'])->middleware('auth', 'admin');
Route::post('/product-images/reorder', [ProductImageController::class, 'reorder'])->middleware('auth', 'admin');

// SEO routes
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Address routes
    Route::post('/address', [AddressController::class, 'store'])->name('address.store');
    Route::post('/address/{id}/set-default', [AddressController::class, 'setDefault'])->name('address.setDefault');
    Route::delete('/address/{id}', [AddressController::class, 'destroy'])->name('address.destroy');
    
    // Review routes
    Route::post('/product/{product}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/review/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    
    // Wishlist routes
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    
    // Coupon routes
    Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
    Route::post('/coupon/remove', [CouponController::class, 'remove'])->name('coupon.remove');
    
    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // My Orders
    Route::get('/my-orders', [MyOrderController::class, 'index'])->name('my-orders.index');
    Route::get('/my-orders/{id}', [MyOrderController::class, 'show'])->name('my-orders.show');
    Route::post('/my-orders/{id}/cancel', [MyOrderController::class, 'cancel'])->name('my-orders.cancel');
});

// Admin login routes
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    
    // Quản lý đơn hàng
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/print', [AdminOrderController::class, 'print'])->name('orders.print');
    Route::get('orders/export/excel', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    
    // Quản lý doanh thu
    Route::get('revenue', [AdminRevenueController::class, 'index'])->name('revenue.index');
    Route::get('revenue/export', [AdminRevenueController::class, 'export'])->name('revenue.export');
    
    // Quản lý người dùng
    Route::resource('users', AdminUserController::class);
    
    // Quản lý mã giảm giá
    Route::resource('coupons', AdminCouponController::class);
    Route::post('coupons/{coupon}/toggle', [AdminCouponController::class, 'toggleStatus'])->name('coupons.toggle');
    
    // Quản lý banner
    Route::resource('banners', AdminBannerController::class);
    Route::post('banners/{banner}/toggle', [AdminBannerController::class, 'toggleStatus'])->name('banners.toggle');
});

// Authentication routes
require __DIR__.'/auth.php';
