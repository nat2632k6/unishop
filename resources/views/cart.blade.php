@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Giỏ hàng của bạn</h1>

        @if(empty($cart))
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.68 4.32a1 1 0 00.95 1.68h9.46a1 1 0 00.95-1.68L15 13M9 19a2 2 0 100 4 2 2 0 000-4zm8 0a2 2 0 100 4 2 2 0 000-4z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Giỏ hàng trống</h3>
                <p class="text-gray-500 mb-8">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                <a href="{{ route('home') }}" class="inline-flex items-center bg-black text-white px-8 py-3 rounded-lg hover:bg-gray-800 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Tiếp tục mua sắm
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <!-- Danh sách sản phẩm -->
                <div class="divide-y divide-gray-200">
                    @foreach($cart as $id => $item)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex gap-6 items-start">
                                <!-- Ảnh sản phẩm -->
                                <img src="{{ $item['image'] ?: 'https://via.placeholder.com/120x120?text=Product' }}" 
                                     alt="{{ $item['name'] }}" 
                                     class="w-32 h-32 object-cover rounded-lg flex-shrink-0">
                                
                                <!-- Thông tin sản phẩm -->
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $item['name'] }}</h3>
                                    <p class="text-red-500 font-bold text-xl mb-4">Giá: {{ number_format($item['price']) }}đ</p>
                                    
                                    @php
                                        $isPerfume = strpos($id, 'nuoc-hoa') !== false || (isset($item['size']) && in_array($item['size'], ['30ml', '50ml', '100ml', '150ml']));
                                    @endphp
                                    
                                    @if($item['color'] !== 'default' || $item['size'] !== 'default')
                                    <div class="mb-3 text-sm text-gray-600">
                                        @if($isPerfume)
                                            @if($item['color'] !== 'default')
                                            <p><strong>Mùi hương:</strong> {{ $item['color'] }}</p>
                                            @endif
                                            @if($item['size'] !== 'default')
                                            <p><strong>Dung tích:</strong> {{ $item['size'] }}</p>
                                            @endif
                                        @else
                                            @if($item['color'] !== 'default')
                                            <p><strong>Màu:</strong> {{ $item['color'] }}</p>
                                            @endif
                                            @if($item['size'] !== 'default')
                                            <p><strong>Size:</strong> {{ $item['size'] }}</p>
                                            @endif
                                        @endif
                                    </div>
                                    @endif
                                    
                                    <div class="flex items-center justify-between">
                                        <!-- Số lượng -->
                                        <div class="flex items-center gap-4">
                                            <span class="text-gray-700 font-medium">Số lượng:</span>
                                            <div class="flex items-center border border-gray-300 rounded-lg">
                                                <form action="{{ route('cart.update', $id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                                                    <button type="submit" class="px-4 py-2 hover:bg-gray-100 text-gray-600 font-bold">−</button>
                                                </form>
                                                <span class="px-6 py-2 border-x border-gray-300 font-semibold">{{ $item['quantity'] }}</span>
                                                <form action="{{ route('cart.update', $id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                                    <button type="submit" class="px-4 py-2 hover:bg-gray-100 text-gray-600 font-bold">+</button>
                                                </form>
                                            </div>
                                        </div>
                                        
                                        <!-- Tổng tiền -->
                                        <div class="text-right">
                                            <p class="text-gray-600 text-sm mb-1">Tổng</p>
                                            <p class="font-bold text-2xl text-gray-900">{{ number_format($item['price'] * $item['quantity']) }}đ</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Nút xóa -->
                                    <div class="mt-4">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 flex items-center gap-2 font-medium">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Tổng tiền và nút thanh toán -->
                <div class="bg-gray-50 p-6 border-t border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-2xl font-bold text-gray-900">Tổng cộng:</span>
                        <span class="text-3xl font-bold text-red-500">{{ number_format($total) }}đ</span>
                    </div>
                    
                    <div class="flex gap-4">
                        <a href="{{ route('home') }}" class="flex-1 bg-gray-200 text-gray-800 py-4 rounded-lg text-center font-semibold hover:bg-gray-300 transition-colors text-lg">
                            Tiếp tục mua sắm
                        </a>
                        <a href="{{ route('checkout.index') }}" class="flex-1 bg-black text-white py-4 rounded-lg text-center font-semibold hover:bg-gray-800 transition-colors text-lg">
                            Thanh toán
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
