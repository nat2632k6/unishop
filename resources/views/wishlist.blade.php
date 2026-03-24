@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Danh sách yêu thích</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($wishlists->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg mb-4">Danh sách yêu thích của bạn đang trống</p>
            <a href="{{ route('home') }}" class="text-blue-600 hover:underline">Tiếp tục mua sắm</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($wishlists as $wishlist)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <a href="{{ route('product.show', $wishlist->product->slug) }}">
                        <img src="{{ asset('storage/' . $wishlist->product->image) }}" alt="{{ $wishlist->product->name }}" class="w-full h-48 object-cover">
                    </a>
                    <div class="p-4">
                        <a href="{{ route('product.show', $wishlist->product->slug) }}" class="text-lg font-semibold hover:text-blue-600">
                            {{ $wishlist->product->name }}
                        </a>
                        <p class="text-red-600 font-bold mt-2">{{ number_format($wishlist->product->price) }}đ</p>
                        
                        <div class="flex gap-2 mt-4">
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Thêm vào giỏ
                                </button>
                            </form>
                            
                            <form action="{{ route('wishlist.toggle', $wishlist->product) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
