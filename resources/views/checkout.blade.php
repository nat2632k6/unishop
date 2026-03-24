@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Thanh toán</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Form thông tin khách hàng -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-6">Thông tin giao hàng</h2>

                @auth
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <label class="block text-sm font-medium text-gray-700">Địa chỉ đã lưu</label>
                        <button type="button" onclick="openAddressModal()" class="text-blue-600 hover:text-blue-800 flex items-center gap-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="text-sm font-medium">Thêm địa chỉ</span>
                        </button>
                    </div>
                    
                    @if($addresses->count() > 0)
                    <div class="space-y-2 max-h-60 overflow-y-auto">
                        @foreach($addresses as $addr)
                        <div class="flex items-start p-3 border rounded-lg hover:bg-gray-50 {{ $addr->is_default ? 'border-blue-500 bg-blue-50' : '' }}">
                            <input type="radio" name="saved_address" value="{{ $addr->id }}" class="mt-1 mr-3" 
                                   {{ $addr->is_default ? 'checked' : '' }}
                                   onchange="fillAddress('{{ $addr->phone }}', `{{ $addr->address }}`)">
                            <div class="flex-1">
                                <div class="font-medium">{{ $addr->label }}</div>
                                <div class="text-sm text-gray-600">{{ $addr->phone }}</div>
                                <div class="text-sm text-gray-600">{{ $addr->address }}</div>
                            </div>
                            <div class="flex flex-col gap-1">
                                @if(!$addr->is_default)
                                <form action="{{ route('address.setDefault', $addr->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs text-blue-600 hover:underline">Đặt mặc định</button>
                                </form>
                                @else
                                <span class="text-xs bg-blue-600 text-white px-2 py-1 rounded">Mặc định</span>
                                @endif
                                <form action="{{ route('address.destroy', $addr->id) }}" method="POST" class="inline" onsubmit="return confirm('Xóa địa chỉ này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Xóa</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-500 text-center py-4">Chưa có địa chỉ nào. Nhấn dấu + để thêm địa chỉ mới.</p>
                    @endif
                </div>
                @endauth

                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên *</label>
                            <input type="text" name="name" value="{{ old('name', $user ? $user->name : '') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" name="email" value="{{ old('email', $user ? $user->email : '') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại *</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user ? $user->phone : '') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ giao hàng *</label>
                            <textarea name="address" rows="3" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black" onchange="updateShippingFee()">{{ old('address', $user ? $user->address : '') }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phương thức thanh toán *</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }} class="mr-2">
                                    <span>Thanh toán khi nhận hàng (COD)</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="payment_method" value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }} class="mr-2">
                                    <span>Chuyển khoản ngân hàng</span>
                                </label>
                            </div>
                            @error('payment_method')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition-colors">
                            Đặt hàng
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tóm tắt đơn hàng -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-6">Đơn hàng của bạn</h2>

                <div class="space-y-4">
                    @foreach($cart as $id => $item)
                        <div class="flex items-center justify-between py-2 border-b border-gray-200">
                            <div class="flex items-center">
                                <img src="{{ $item['image'] ?: 'https://via.placeholder.com/60x60?text=Product' }}" 
                                     alt="{{ $item['name'] }}" 
                                     class="w-12 h-12 object-cover rounded mr-3">
                                <div>
                                    <h4 class="font-medium">{{ $item['name'] }}</h4>
                                    <p class="text-sm text-gray-500">Số lượng: {{ $item['quantity'] }}</p>
                                    @php
                                        $isPerfume = strpos($id, 'nuoc-hoa') !== false || (isset($item['size']) && in_array($item['size'], ['30ml', '50ml', '100ml', '150ml']));
                                    @endphp
                                    @if($item['color'] !== 'default' || $item['size'] !== 'default')
                                    <p class="text-xs text-gray-500 mt-1">
                                        @if($isPerfume)
                                            @if($item['color'] !== 'default')
                                            Mùi: {{ $item['color'] }}
                                            @endif
                                            @if($item['size'] !== 'default')
                                            {{ $item['color'] !== 'default' ? ' | ' : '' }}{{ $item['size'] }}
                                            @endif
                                        @else
                                            @if($item['color'] !== 'default')
                                            Màu: {{ $item['color'] }}
                                            @endif
                                            @if($item['size'] !== 'default')
                                            {{ $item['color'] !== 'default' ? ' | ' : '' }}Size: {{ $item['size'] }}
                                            @endif
                                        @endif
                                    </p>
                                    @endif
                                </div>
                            </div>
                            <span class="font-semibold">{{ number_format($item['price'] * $item['quantity']) }}đ</span>
                        </div>
                    @endforeach
                </div>

                @php
                    $discount = 0;
                    if (session('coupon')) {
                        $coupon = (object) session('coupon');
                        if ($coupon->type === 'fixed') {
                            $discount = min($coupon->value, $total);
                        } else {
                            $discount = ($total * $coupon->value) / 100;
                        }
                    }
                @endphp

                <div class="mt-4">
                    @if(session('coupon'))
                    <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg mb-3">
                        <div>
                            <p class="text-sm font-medium text-green-800">Mã: {{ session('coupon')['code'] }}</p>
                            <p class="text-xs text-green-600">Giảm {{ number_format($discount) }}đ</p>
                        </div>
                        <form action="{{ route('coupon.remove') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <form action="{{ route('coupon.apply') }}" method="POST" class="mb-3">
                        @csrf
                        <div class="flex gap-2">
                            <input type="text" name="code" placeholder="Nhập mã giảm giá" class="flex-1 px-3 py-2 border rounded-lg text-sm">
                            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-900">
                                Áp dụng
                            </button>
                        </div>
                    </form>
                    @endif
                    
                    @if(session('error'))
                    <p class="text-red-500 text-sm mb-2">{{ session('error') }}</p>
                    @endif
                </div>

                <div class="border-t border-gray-200 pt-4 mt-4 space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Tạm tính:</span>
                        <span>{{ number_format($total) }}đ</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Phí vận chuyển:</span>
                        <span id="shippingFeeDisplay">Tính toán...</span>
                    </div>
                    @if($discount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Giảm giá:</span>
                        <span>-{{ number_format($discount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center text-lg font-bold pt-2 border-t">
                        <span>Tổng cộng:</span>
                        <span class="text-red-500" id="totalDisplay">{{ number_format($total - $discount) }}đ</span>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold mb-2">Chính sách giao hàng</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Giao hàng trong 2-3 ngày làm việc</li>
                        <li>• Kiểm tra hàng trước khi thanh toán</li>
                        <li>• Phí vận chuyển tính theo khoảng cách</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal thêm địa chỉ -->
<div id="addressModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <h3 class="text-xl font-semibold mb-4">Thêm địa chỉ mới</h3>
        <form action="{{ route('address.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nhãn *</label>
                    <input type="text" name="label" placeholder="Nhà riêng, Văn phòng..." required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại *</label>
                    <input type="tel" name="phone" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ *</label>
                    <textarea name="address" rows="3" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                </div>
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_default" value="1" class="mr-2">
                        <span class="text-sm">Đặt làm địa chỉ mặc định</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddressModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Hủy</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-800">Lưu</button>
            </div>
        </form>
    </div>
</div>

<script>
const shippingRates = {
    near: { min: 20000, max: 25000 },
    far: { min: 30000, max: 40000 },
    default: 25000
};

const nearProvinces = ['quang nam', 'quang ngai', 'thua thien hue', 'da nang'];
const farProvinces = ['ha noi', 'hai phong', 'bac ninh', 'bac giang', 'lang son', 'cao bang', 'ha giang', 'tuyen quang', 'yen bai', 'thai nguyen', 'phu tho', 'vinh phuc', 'bac kan', 'dien bien', 'lai chau', 'son la', 'hoa binh', 'thanh hoa', 'nghe an', 'ha tinh', 'quang binh', 'quang tri', 'kien giang', 'ca mau', 'bac lieu', 'soc trang', 'tra vinh', 'ben tre', 'tien giang', 'long an', 'dong thap', 'an giang', 'vinh long', 'can tho', 'hau giang', 'dong nai', 'binh duong', 'binh phuoc', 'tay ninh', 'ho chi minh', 'ba ria vung tau', 'lam dong', 'dak lak', 'dak nong', 'gia lai', 'kon tum'];

function extractProvince(address) {
    address = address.toLowerCase().trim();
    const keywords = ['tinh', 'thanh pho', 'tp', 'tp.', 'tpho', 'tp hcm', 'ha noi', 'hcm', 'sai gon'];
    keywords.forEach(k => address = address.replace(k, ''));
    const parts = address.split(/[,\-\/]/);
    for (let i = parts.length - 1; i >= 0; i--) {
        const part = parts[i].trim();
        if (part.length > 2) return part;
    }
    return '';
}

function calculateShippingFee(address) {
    const province = extractProvince(address);
    if (nearProvinces.some(p => province.includes(p) || p.includes(province))) {
        return Math.floor(Math.random() * (shippingRates.near.max - shippingRates.near.min + 1)) + shippingRates.near.min;
    }
    if (farProvinces.some(p => province.includes(p) || p.includes(province))) {
        return Math.floor(Math.random() * (shippingRates.far.max - shippingRates.far.min + 1)) + shippingRates.far.min;
    }
    return shippingRates.default;
}

function updateShippingFee() {
    const address = document.querySelector('textarea[name="address"]').value;
    const fee = calculateShippingFee(address);
    const subtotal = {{ $total }};
    const discount = {{ $discount }};
    const total = subtotal + fee - discount;
    
    document.getElementById('shippingFeeDisplay').textContent = new Intl.NumberFormat('vi-VN').format(fee) + 'đ';
    document.getElementById('totalDisplay').textContent = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
}

document.addEventListener('DOMContentLoaded', function() {
    updateShippingFee();
    document.querySelector('textarea[name="address"]').addEventListener('change', updateShippingFee);
});

function fillAddress(phone, address) {
    document.querySelector('input[name="phone"]').value = phone;
    document.querySelector('textarea[name="address"]').value = address;
    updateShippingFee();
}

function openAddressModal() {
    document.getElementById('addressModal').classList.remove('hidden');
}

function closeAddressModal() {
    document.getElementById('addressModal').classList.add('hidden');
}
</script>

@endsection
