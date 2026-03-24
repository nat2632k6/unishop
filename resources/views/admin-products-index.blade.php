@extends('admin.layout')

@section('title', 'Quản lý Sản phẩm')
@section('page-title', 'Quản lý Sản phẩm')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold">Danh sách sản phẩm</h2>
    <a href="{{ route('admin.products.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
        + Thêm sản phẩm mới
    </a>
</div>

<!-- Tìm kiếm và Lọc -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" action="{{ route('admin.products.index') }}" class="space-y-4">
        <!-- Hàng 1: Tìm kiếm -->
        <div class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Tìm kiếm sản phẩm..." 
                   class="flex-1 px-4 py-2 border rounded-lg">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Tìm kiếm
            </button>
        </div>
        
        <!-- Hàng 2: Lọc theo danh mục và loại sản phẩm -->
        <div class="grid grid-cols-2 gap-4">
            <!-- Lọc theo danh mục -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Danh mục</label>
                <select name="category" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Lọc theo loại sản phẩm -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Loại sản phẩm</label>
                <select name="product_type" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">-- Tất cả sản phẩm --</option>
                    <option value="new" {{ request('product_type') == 'new' ? 'selected' : '' }}>
                        Sản phẩm mới (30 ngày gần đây)
                    </option>
                    <option value="old" {{ request('product_type') == 'old' ? 'selected' : '' }}>
                        Sản phẩm cũ (trước 30 ngày)
                    </option>
                </select>
            </div>
        </div>
        
        <!-- Nút lọc và xóa bộ lọc -->
        <div class="flex gap-2">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                Áp dụng bộ lọc
            </button>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Xóa bộ lọc
            </a>
        </div>
    </form>
</div>

<!-- Bảng sản phẩm -->
<div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hình ảnh</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên sản phẩm</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Danh mục</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giá</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kho</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hành động</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $product)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/50x50' }}" 
                                 alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->category->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($product->price) }}đ</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->stock }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.products.show', $product) }}" class="text-blue-600 hover:text-blue-900">Xem</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-green-600 hover:text-green-900">Sửa</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" 
                                      onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Không có sản phẩm nào</td>
                    </tr>
                @endforelse
            </tbody>
    </div>
</div>

<!-- Phân trang -->
<div class="mt-6">
    {{ $products->links() }}
</div>

@endsection