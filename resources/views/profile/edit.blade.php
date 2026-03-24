@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Thông tin cá nhân</h1>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sidebar -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="text-center mb-6">
                    <div class="w-24 h-24 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                </div>
                <nav class="space-y-2">
                    <a href="#info" onclick="showTab('info')" id="tab-info" class="tab-link block px-4 py-2 rounded-lg bg-black text-white">
                        Thông tin cá nhân
                    </a>
                    <a href="#password" onclick="showTab('password')" id="tab-password" class="tab-link block px-4 py-2 rounded-lg hover:bg-gray-100">
                        Đổi mật khẩu
                    </a>
                    <a href="#addresses" onclick="showTab('addresses')" id="tab-addresses" class="tab-link block px-4 py-2 rounded-lg hover:bg-gray-100">
                        Địa chỉ của tôi
                    </a>
                    <a href="{{ route('my-orders.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100">
                        Đơn hàng của tôi
                    </a>
                </nav>
            </div>

            <!-- Content -->
            <div class="lg:col-span-2">
                <!-- Thông tin cá nhân -->
                <div id="content-info" class="tab-content bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-semibold mb-6">Thông tin cá nhân</h2>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại</label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ</label>
                                <textarea name="address" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                                Cập nhật thông tin
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Đổi mật khẩu -->
                <div id="content-password" class="tab-content bg-white rounded-lg shadow-sm p-6 hidden">
                    <h2 class="text-xl font-semibold mb-6">Đổi mật khẩu</h2>
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu hiện tại</label>
                                <input type="password" name="current_password" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                                @error('current_password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu mới</label>
                                <input type="password" name="password" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu mới</label>
                                <input type="password" name="password_confirmation" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black">
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="bg-black text-white px-6 py-2 rounded-lg hover:bg-gray-800">
                                Đổi mật khẩu
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Địa chỉ -->
                <div id="content-addresses" class="tab-content bg-white rounded-lg shadow-sm p-6 hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold">Địa chỉ của tôi</h2>
                        <button onclick="openAddressModal()" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Thêm địa chỉ
                        </button>
                    </div>

                    @if($user->addresses->count() > 0)
                    <div class="space-y-3">
                        @foreach($user->addresses as $addr)
                        <div class="border rounded-lg p-4 {{ $addr->is_default ? 'border-blue-500 bg-blue-50' : '' }}">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="font-semibold">{{ $addr->label }}</div>
                                    <div class="text-sm text-gray-600 mt-1">{{ $addr->phone }}</div>
                                    <div class="text-sm text-gray-600">{{ $addr->address }}</div>
                                </div>
                                <div class="flex flex-col gap-2">
                                    @if(!$addr->is_default)
                                    <form action="{{ route('address.setDefault', $addr->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-sm text-blue-600 hover:underline">Đặt mặc định</button>
                                    </form>
                                    @else
                                    <span class="text-sm bg-blue-600 text-white px-3 py-1 rounded">Mặc định</span>
                                    @endif
                                    <form action="{{ route('address.destroy', $addr->id) }}" method="POST" onsubmit="return confirm('Xóa địa chỉ này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:underline">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-center text-gray-500 py-8">Chưa có địa chỉ nào</p>
                    @endif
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
function showTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-link').forEach(el => {
        el.classList.remove('bg-black', 'text-white');
        el.classList.add('hover:bg-gray-100');
    });
    
    document.getElementById('content-' + tab).classList.remove('hidden');
    document.getElementById('tab-' + tab).classList.add('bg-black', 'text-white');
    document.getElementById('tab-' + tab).classList.remove('hover:bg-gray-100');
}

function openAddressModal() {
    document.getElementById('addressModal').classList.remove('hidden');
}

function closeAddressModal() {
    document.getElementById('addressModal').classList.add('hidden');
}
</script>

@endsection
