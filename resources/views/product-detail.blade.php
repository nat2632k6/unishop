@extends('layouts.app')

@section('content')

<div class="bg-gradient-to-b from-gray-50 to-white min-h-screen py-8">
    <div class="container mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-600 mb-6 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Trang chủ</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-blue-600 transition-colors">{{ $product->category->name }}</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $product->name }}</span>
        </nav>

        <!-- Layout 2 cột -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Cột trái: Ảnh sản phẩm -->
            <div>
                <div class="bg-white rounded-2xl shadow-xl p-6 sticky top-4 border border-gray-100">
                    <!-- Badges -->
                    <div class="absolute top-8 left-8 z-10 flex flex-col gap-2">
                        @if($product->discount_amount > 0)
                        @php
                            $discountPercent = round(($product->discount_amount / $product->price) * 100);
                        @endphp
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">-{{ $discountPercent }}%</span>
                        @endif
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">HOT</span>
                    </div>
                    
                    <div class="aspect-square mb-4 overflow-hidden rounded-xl bg-gray-100 relative group">
                        <img id="mainImage" src="{{ $product->mainImage ? asset($product->mainImage->image) : ($product->image ? asset($product->image) : 'https://via.placeholder.com/600x600?text=Product') }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        
                        <!-- Zoom icon -->
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300 flex items-center justify-center">
                            <svg class="w-12 h-12 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-4 gap-3" id="thumbnailContainer">
                        @php
                            $images = $product->images()->get();
                        @endphp
                        @if($images->count() > 0)
                            @foreach($images as $index => $img)
                            <div class="thumbnail-item aspect-square rounded-lg overflow-hidden border-2 {{ $img->is_main ? 'border-black' : 'border-gray-200' }} hover:border-black cursor-pointer transition-colors relative group" data-image-id="{{ $img->id }}">
                                <img src="{{ asset($img->image) }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover" onclick="changeMainImage('{{ asset($img->image) }}', this, {{ $img->id }})">
                                @auth
                                    @if(auth()->user()->role === 'admin')
                                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
                                        <button onclick="deleteImage({{ $img->id }})" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition-colors" title="Xóa">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                        </button>
                                    </div>
                                    @endif
                                @endauth
                            </div>
                            @endforeach
                        @else
                            <div class="thumbnail-item aspect-square rounded-lg overflow-hidden border-2 border-black cursor-pointer transition-colors">
                                <img src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/150x150?text=Product' }}" alt="Thumbnail 1" class="w-full h-full object-cover" onclick="changeMainImage(this.src, this)">
                            </div>
                        @endif
                        @auth
                            @if(auth()->user()->role === 'admin')
                            <div class="aspect-square rounded-lg overflow-hidden border-2 border-dashed border-gray-300 hover:border-blue-500 cursor-pointer transition-colors flex items-center justify-center bg-gray-50 hover:bg-blue-50 group" onclick="document.getElementById('imageUpload').click()">
                                <div class="text-center">
                                    <svg class="w-6 h-6 text-gray-400 group-hover:text-blue-500 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    <p class="text-xs text-gray-500 group-hover:text-blue-500">Thêm ảnh</p>
                                </div>
                            </div>
                            <input type="file" id="imageUpload" class="hidden" accept="image/*" onchange="uploadImage(event)">
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Cột phải: Thông tin sản phẩm -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                <!-- Category Badge -->
                <div class="mb-3">
                    <span class="inline-block bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold">{{ $product->category->name }}</span>
                </div>
                
                <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4 leading-tight">{{ $product->name }}</h1>
                
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="flex text-yellow-400">
                            @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            @endfor
                        </div>
                        <span class="text-gray-900 font-semibold">5.0</span>
                    </div>
                    <span class="text-gray-400">|</span>
                    <span class="text-gray-600">{{ $product->reviews->count() }} đánh giá</span>
                    <span class="text-gray-400">|</span>
                    <span class="text-gray-600">Đã bán: <strong class="text-gray-900">{{ $product->totalSold() }}</strong></span>
                </div>

                <div class="mb-8 pb-8 border-b border-gray-200 bg-gradient-to-r from-red-50 to-orange-50 -mx-8 px-8 py-6">
                    <div class="flex items-baseline gap-4 mb-3">
                        @php
                            $finalPrice = $product->price - ($product->discount_amount ?? 0);
                        @endphp
                        <span class="text-4xl lg:text-5xl font-bold text-red-600">{{ number_format($finalPrice) }}đ</span>
                        @if($product->discount_amount > 0)
                        <span class="text-xl text-gray-400 line-through">{{ number_format($product->price) }}đ</span>
                        @endif
                    </div>
                    @if($product->discount_amount > 0)
                    <div class="flex items-center gap-2 text-green-600 font-medium">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Tiết kiệm {{ number_format($product->discount_amount) }}đ</span>
                    </div>
                    @endif
                </div>

                <div class="mb-8 space-y-3 bg-gray-50 rounded-xl p-5">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Miễn phí vận chuyển cho đơn hàng từ 500.000đ</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Đổi trả miễn phí trong vòng 30 ngày</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Còn hàng: <strong>{{ $product->stock ?? 0 }}</strong> sản phẩm</span>
                    </div>
                </div>

                @if($product->category->slug == 'nuoc-hoa')
                <!-- Chọn mùi hương -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 3v1H8c-.55 0-1 .45-1 1v1c0 .55.45 1 1 1h8c.55 0 1-.45 1-1V5c0-.55-.45-1-1-1h-1V3c0-.55-.45-1-1-1h-4c-.55 0-1 .45-1 1zm2 3h2v8h-2V6zm-3 2v8c0 1.1.9 2 2 2h4c1.1 0 2-.9 2-2V8h-8z"/></svg>
                        Chọn mùi hương
                    </label>
                    <div class="flex gap-3 flex-wrap">
                        <button onclick="selectColor(this, 'Hương hoa')" class="color-btn px-5 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-semibold shadow-sm hover:shadow-md" data-color="Hương hoa">Hương hoa</button>
                        <button onclick="selectColor(this, 'Hương gỗ')" class="color-btn px-5 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-semibold shadow-sm hover:shadow-md" data-color="Hương gỗ">Hương gỗ</button>
                        <button onclick="selectColor(this, 'Hương trái cây')" class="color-btn px-5 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-semibold shadow-sm hover:shadow-md" data-color="Hương trái cây">Hương trái cây</button>
                        <button onclick="selectColor(this, 'Hương xạ hương')" class="color-btn px-5 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-semibold shadow-sm hover:shadow-md" data-color="Hương xạ hương">Hương xạ hương</button>
                        <button onclick="selectColor(this, 'Hương biển')" class="color-btn px-5 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-semibold shadow-sm hover:shadow-md" data-color="Hương biển">Hương biển</button>
                    </div>
                    <p class="text-sm text-gray-600 mt-3 bg-blue-50 px-3 py-2 rounded-lg inline-block">Mùi hương: <span id="selectedColor" class="font-bold text-blue-600">Chưa chọn</span></p>
                </div>

                <!-- Chọn dung tích -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z"></path></svg>
                        Chọn dung tích
                    </label>
                    <div class="flex gap-3 flex-wrap">
                        <button onclick="selectSize(this, '30ml')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="30ml">30ml</button>
                        <button onclick="selectSize(this, '50ml')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="50ml">50ml</button>
                        <button onclick="selectSize(this, '100ml')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="100ml">100ml</button>
                        <button onclick="selectSize(this, '150ml')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="150ml">150ml</button>
                    </div>
                    <p class="text-sm text-gray-600 mt-3 bg-blue-50 px-3 py-2 rounded-lg inline-block">Dung tích: <span id="selectedSize" class="font-bold text-blue-600">Chưa chọn</span></p>
                </div>
                @else
                // amazonq-ignore-next-line
                <!-- Chọn màu sắc -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 2a2 2 0 00-2 2v11a3 3 0 106 0V4a2 2 0 00-2-2H4zm1 14a1 1 0 100-2 1 1 0 000 2zm5-1.757l4.9-4.9a2 2 0 000-2.828L13.485 5.1a2 2 0 00-2.828 0L10 5.757v8.486zM16 18H9.071l6-6H16a2 2 0 012 2v2a2 2 0 01-2 2z" clip-rule="evenodd"></path></svg>
                        Chọn màu
                    </label>
                    <div class="flex gap-3 flex-wrap">
                        <button onclick="selectColor(this, 'Đen')" class="color-btn w-14 h-14 rounded-full border-3 border-gray-300 hover:border-blue-500 transition-all shadow-md hover:shadow-lg bg-black" data-color="Đen" title="Đen"></button>
                        <button onclick="selectColor(this, 'Trắng')" class="color-btn w-14 h-14 rounded-full border-3 border-gray-300 hover:border-blue-500 transition-all shadow-md hover:shadow-lg bg-white" data-color="Trắng" title="Trắng"></button>
                        <button onclick="selectColor(this, 'Xám')" class="color-btn w-14 h-14 rounded-full border-3 border-gray-300 hover:border-blue-500 transition-all shadow-md hover:shadow-lg bg-gray-500" data-color="Xám" title="Xám"></button>
                        <button onclick="selectColor(this, 'Đỏ')" class="color-btn w-14 h-14 rounded-full border-3 border-gray-300 hover:border-blue-500 transition-all shadow-md hover:shadow-lg bg-red-600" data-color="Đỏ" title="Đỏ"></button>
                        <button onclick="selectColor(this, 'Xanh')" class="color-btn w-14 h-14 rounded-full border-3 border-gray-300 hover:border-blue-500 transition-all shadow-md hover:shadow-lg bg-blue-600" data-color="Xanh" title="Xanh"></button>
                    </div>
                    <p class="text-sm text-gray-600 mt-3 bg-blue-50 px-3 py-2 rounded-lg inline-block">Màu: <span id="selectedColor" class="font-bold text-blue-600">Chưa chọn</span></p>
                </div>

                <!-- Chọn size -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z"></path></svg>
                        Chọn size
                    </label>
                    <div class="flex gap-3 flex-wrap">
                        <button onclick="selectSize(this, 'S')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="S">S</button>
                        <button onclick="selectSize(this, 'M')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="M">M</button>
                        <button onclick="selectSize(this, 'L')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="L">L</button>
                        <button onclick="selectSize(this, 'XL')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="XL">XL</button>
                        <button onclick="selectSize(this, 'XXL')" class="size-btn px-6 py-3 border-2 border-gray-300 rounded-xl hover:border-blue-500 hover:bg-blue-500 hover:text-white transition-all font-bold shadow-sm hover:shadow-md" data-size="XXL">XXL</button>
                    </div>
                    <p class="text-sm text-gray-600 mt-3 bg-blue-50 px-3 py-2 rounded-lg inline-block">Size: <span id="selectedSize" class="font-bold text-blue-600">Chưa chọn</span></p>
                </div>
                @endif

                <div class="mb-8">
                    <label class="block text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"></path></svg>
                        Số lượng
                    </label>
                    <div class="flex items-center gap-4">
                        <button onclick="decreaseQty()" class="w-14 h-14 border-2 border-gray-300 rounded-xl hover:bg-blue-500 hover:text-white hover:border-blue-500 font-bold text-2xl transition-all shadow-sm hover:shadow-md">−</button>
                        <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock ?? 0 }}" class="w-28 text-center border-2 border-gray-300 rounded-xl py-3 font-bold text-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                        <button onclick="increaseQty()" class="w-14 h-14 border-2 border-gray-300 rounded-xl hover:bg-blue-500 hover:text-white hover:border-blue-500 font-bold text-2xl transition-all shadow-sm hover:shadow-md">+</button>
                    </div>
                    <p class="text-sm text-gray-600 mt-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span>Còn lại: <strong class="text-green-600">{{ $product->stock ?? 0 }}</strong> sản phẩm</span>
                    </p>
                </div>

                <div class="space-y-3">
                    <button onclick="addToCart()"
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                        </svg>
                        THÊM VÀO GIỎ HÀNG
                    </button>
                    <button onclick="buyNow()" class="w-full bg-gradient-to-r from-red-600 to-orange-600 text-white py-4 rounded-xl font-bold text-lg hover:from-red-700 hover:to-orange-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        MUA NGAY - GIAO HÀNG NHANH
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabs: Mô tả chi tiết & Đánh giá -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-12 border border-gray-100">
            <div class="flex border-b border-gray-200 mb-6">
                <button onclick="switchTab('description')" id="tab-description" class="tab-btn px-6 py-3 font-bold text-blue-600 border-b-2 border-blue-600 transition-colors">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>
                        Mô tả chi tiết
                    </div>
                </button>
                <button onclick="switchTab('reviews')" id="tab-reviews" class="tab-btn px-6 py-3 font-bold text-gray-600 hover:text-blue-600 transition-colors">
                    <div class="flex items-center gap-2">
                        
                        
                       
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        Đánh giá ({{ $product->reviews->count() }})
                    </div>
                </button>
            </div>
            
            <!-- Tab Content: Mô tả -->
            <div id="content-description" class="tab-content">
                <div class="prose max-w-none">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Thông tin sản phẩm</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">{{ $product->description ?? 'Sản phẩm chất lượng cao với thiết kế hiện đại, phù hợp với mọi lứa tuổi. Chất liệu cao cấp, bền đẹp theo thời gian.' }}</p>
                    
                    <div class="grid md:grid-cols-2 gap-6 mt-6">
                        <div class="bg-blue-50 p-4 rounded-xl">
                            <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                                Đặc điểm nổi bật
                            </h4>
                            <ul class="space-y-2 text-gray-700">
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Chất liệu cao cấp, bền đẹp
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Thiết kế hiện đại, thời trang
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Dễ dàng vệ sinh, bảo quản
                                </li>
                            </ul>
                        </div>
                        <div class="bg-green-50 p-4 rounded-xl">
                            <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                Chính sách bảo hành
                            </h4>
                            <ul class="space-y-2 text-gray-700">
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Bảo hành 12 tháng
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Đổi trả trong 30 ngày
                                </li>
                                <li class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Hỗ trợ 24/7
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tab Content: Đánh giá -->
            <div id="content-reviews" class="tab-content hidden">
            
            @auth
                @php
                    $userReview = $product->reviews()->where('user_id', auth()->id())->first();
                @endphp
                
                @if(!$userReview)
                <form action="{{ route('reviews.store', $product) }}" method="POST" class="mb-8 p-6 bg-gray-50 rounded-lg">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Đánh giá của bạn</label>
                        
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" required>
                                <svg class="w-8 h-8 text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            </label>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Nhận xét</label>
                       
                        // amazonq-ignore-next-line
                        <textarea name="comment" rows="3" class="w-full px-3 py-2 border rounded-lg" placeholder="Chia sẻ trải nghiệm của bạn..."></textarea>
                    </div>
                    <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                        Gửi đánh giá
                    </button>
                </form>
                @endif
            @endauth
            
            @guest
            <p class="text-gray-500 mb-8"><a href="{{ route('login') }}" class="text-blue-600 hover:underline">Đăng nhập</a> để đánh giá sản phẩm</p>
            @endguest
            
            <div class="space-y-4">
                @forelse($product->reviews as $review)
                <div class="border-b pb-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-semibold">{{ $review->user->name }}</p>
                            <div class="flex text-yellow-400">
                                @for($i = 0; $i < $review->rating; $i++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                @endfor
                            </div>
                        </div>
                        <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    @if($review->comment)
                    <p class="text-gray-600">{{ $review->comment }}</p>
                    @endif
                    @auth
                        @if($review->user_id === auth()->id())
                        <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:underline">Xóa</button>
                        </form>
                        @endif
                    @endauth
                </div>
                @empty
                <p class="text-gray-500">Chưa có đánh giá nào</p>
                @endforelse
            </div>
            </div>
        </div>

        <!-- Sản phẩm liên quan -->
        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-8 flex items-center gap-3">
                <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path></svg>
                Sản phẩm liên quan
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @php
                    $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
                        ->where('id', '!=', $product->id)
                        ->take(4)
                        ->get();
                @endphp
                
                @foreach($relatedProducts as $related)
                <a href="{{ route('product.show', $related->slug) }}" class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group border border-gray-100 transform hover:-translate-y-2">
                    <div class="aspect-square overflow-hidden bg-gray-100 relative">
                        <img src="{{ $related->mainImage ? asset($related->mainImage->image) : ($related->image ? asset($related->image) : 'https://via.placeholder.com/300x300?text=Product') }}" 
                             alt="{{ $related->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @php
                            $relatedDiscount = $related->discount_amount ? round(($related->discount_amount / $related->price) * 100) : 0;
                        @endphp
                        @if($relatedDiscount > 0)
                        <div class="absolute top-3 right-3">
                            <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold shadow-lg">-{{ $relatedDiscount }}%</span>
                        </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">{{ $related->name }}</h3>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="flex text-yellow-400">
                                @for($i = 0; $i < 5; $i++)
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500">5.0</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            @php
                                $relatedFinalPrice = $related->price - ($related->discount_amount ?? 0);
                            @endphp
                            <p class="text-red-600 font-bold text-lg">{{ number_format($relatedFinalPrice) }}đ</p>
                            @if($related->discount_amount > 0)
                            <p class="text-gray-400 text-sm line-through">{{ number_format($related->price) }}đ</p>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
const productId = {{ $product->id }};
const productName = '{{ $product->name }}';
const productPrice = {{ $product->price }};
const productImage = '{{ $product->image ? asset($product->image) : '' }}';
let selectedColor = '';
let selectedSize = '';

function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
        btn.classList.add('text-gray-600');
    });
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    document.getElementById('tab-' + tab).classList.remove('text-gray-600');
    document.getElementById('tab-' + tab).classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
    document.getElementById('content-' + tab).classList.remove('hidden');
}

function selectColor(btn, color) {
    document.querySelectorAll('.color-btn').forEach(b => {
        b.classList.remove('ring-4', 'ring-blue-500', 'ring-offset-2', 'scale-110');
    });
    btn.classList.add('ring-4', 'ring-blue-500', 'ring-offset-2', 'scale-110');
    selectedColor = color;
    document.getElementById('selectedColor').textContent = color;
}

function selectSize(btn, size) {
    document.querySelectorAll('.size-btn').forEach(b => {
        b.classList.remove('border-blue-500', 'bg-blue-500', 'text-white', 'scale-105');
        b.classList.add('border-gray-300');
    });
    btn.classList.remove('border-gray-300');
    btn.classList.add('border-blue-500', 'bg-blue-500', 'text-white', 'scale-105');
    selectedSize = size;
    document.getElementById('selectedSize').textContent = size;
}

function changeMainImage(src, imgElement, imageId) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumbnail-item').forEach(item => {
        item.classList.remove('border-black');
        item.classList.add('border-gray-200');
    });
    if (imgElement && imgElement.closest('.thumbnail-item')) {
        imgElement.closest('.thumbnail-item').classList.remove('border-gray-200');
        imgElement.closest('.thumbnail-item').classList.add('border-black');
    }
    
    if (imageId) {
        fetch(`/product-images/${imageId}/set-main`, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')}
        }).catch(e => console.error('Error setting main image:', e));
    }
}

function uploadImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const formData = new FormData();
    formData.append('image', file);
    formData.append('product_id', {{ $product->id }});
    fetch('/product-images/upload', {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')},
        body: formData
    }).then(r => r.json()).then(d => d.success ? location.reload() : alert(d.message)).catch(e => alert('Có lỗi xảy ra!'));
}

function deleteImage(imageId) {
    if (!confirm('Bạn chắc chắn muốn xóa ảnh này?')) return;
    fetch('/product-images/delete', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')},
        body: JSON.stringify({image_id: imageId})
    }).then(r => r.json()).then(d => d.success ? location.reload() : alert(d.message)).catch(e => alert('Có lỗi xảy ra!'));
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function increaseQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    if (input.value < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function addToCart() {
    const isPerfume = '{{ $product->category->slug }}' === 'nuoc-hoa';
    if (!selectedColor || selectedColor === '') {
        alert(isPerfume ? 'Vui lòng chọn mùi hương!' : 'Vui lòng chọn màu!');
        return;
    }
    if (!selectedSize || selectedSize === '') {
        alert(isPerfume ? 'Vui lòng chọn dung tích!' : 'Vui lòng chọn size!');
        return;
    }
    
    const quantity = parseInt(document.getElementById('quantity').value);
    
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity,
            color: selectedColor,
            size: selectedSize
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra!');
    });
}

function buyNow() {
    const isPerfume = '{{ $product->category->slug }}' === 'nuoc-hoa';
    if (!selectedColor || selectedColor === '') {
        alert(isPerfume ? 'Vui lòng chọn mùi hương!' : 'Vui lòng chọn màu!');
        return;
    }
    if (!selectedSize || selectedSize === '') {
        alert(isPerfume ? 'Vui lòng chọn dung tích!' : 'Vui lòng chọn size!');
        return;
    }
    
    const quantity = parseInt(document.getElementById('quantity').value);
    
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity,
            color: selectedColor,
            size: selectedSize
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/checkout';
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra!');
    });
}
</script>

@endsection
