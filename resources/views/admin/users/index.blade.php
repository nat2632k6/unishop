@extends('admin.layout')

@section('title', 'Quản lý Khách hàng')
@section('page-title', 'Quản lý Khách hàng')

@section('content')

<!-- Thống kê -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Tổng khách hàng</p>
                <p class="text-3xl font-bold text-black">{{ $totalCustomers }}</p>
            </div>
            <div class="text-4xl">👥</div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Khách hàng đã mua</p>
                <p class="text-3xl font-bold text-black">{{ $activeCustomers }}</p>
            </div>
            <div class="text-4xl">🛒</div>
        </div>
    </div>
</div>

<!-- Tìm kiếm & Sắp xếp -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" class="flex gap-4">
        <input type="text" name="search" placeholder="Tìm tên, email, SĐT..." value="{{ request('search') }}" 
               class="flex-1 border rounded px-4 py-2">
        <select name="sort" class="border rounded px-4 py-2">
            <option value="">Sắp xếp</option>
            <option value="spending" {{ request('sort') == 'spending' ? 'selected' : '' }}>Chi tiêu cao nhất</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Lọc</button>
    </form>
</div>

<!-- Danh sách khách hàng -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SĐT</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Số đơn hàng</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày đăng ký</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">{{ $user->id }}</td>
                <td class="px-6 py-4 font-semibold">{{ $user->name }}</td>
                <td class="px-6 py-4">{{ $user->email }}</td>
                <td class="px-6 py-4">{{ $user->phone ?? 'N/A' }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                        {{ $user->orders_count }} đơn
                    </span>
                </td>
                <td class="px-6 py-4">{{ $user->created_at->format('d/m/Y') }}</td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:underline">Chi tiết</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Không có khách hàng nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $users->links() }}
</div>

@endsection
