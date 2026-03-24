@extends('admin.layout')

@section('title', 'Báo cáo Doanh thu')
@section('page-title', 'Báo cáo Doanh thu')

@section('content')

<!-- Bộ lọc -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex justify-between items-center">
        <form method="GET" class="flex gap-4">
            <select name="period" class="border rounded px-4 py-2" onchange="this.form.submit()">
                <option value="day" {{ $period == 'day' ? 'selected' : '' }}>7 ngày gần đây</option>
                <option value="week" {{ $period == 'week' ? 'selected' : '' }}>8 tuần gần đây</option>
                <option value="month" {{ $period == 'month' ? 'selected' : '' }}>12 tháng gần đây</option>
                <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Theo năm</option>
            </select>
        </form>
        <a href="{{ route('admin.revenue.export', ['period' => $period]) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            📄 Xuất báo cáo Excel
        </a>
    </div>
</div>

<!-- Thống kê tổng quan -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600 text-sm mb-2">Tổng doanh thu</p>
        <p class="text-3xl font-bold text-green-600">{{ number_format($totalRevenue) }}đ</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600 text-sm mb-2">Tổng đơn hàng</p>
        <p class="text-3xl font-bold text-blue-600">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600 text-sm mb-2">Giá trị TB/đơn</p>
        <p class="text-3xl font-bold text-purple-600">{{ number_format($avgOrderValue) }}đ</p>
    </div>
</div>

<!-- Biểu đồ doanh thu -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-bold mb-4">Biểu đồ doanh thu</h3>
    <canvas id="revenueChart" height="80"></canvas>
</div>

<!-- Top sản phẩm -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-bold mb-4">Top 10 sản phẩm bán chạy</h3>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sản phẩm</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đã bán</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doanh thu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($topProducts as $product)
                <tr>
                    <td class="px-6 py-4 font-semibold">{{ $product->product_name }}</td>
                    <td class="px-6 py-4">{{ $product->total_sold }} sản phẩm</td>
                    <td class="px-6 py-4 font-bold text-green-600">{{ number_format($product->revenue) }}đ</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($revenueData->pluck('period')) !!},
        datasets: [{
            label: 'Doanh thu (đ)',
            data: {!! json_encode($revenueData->pluck('revenue')) !!},
            borderColor: 'rgb(34, 197, 94)',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Số đơn hàng',
            data: {!! json_encode($revenueData->pluck('orders')) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Doanh thu (đ)'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Số đơn hàng'
                },
                grid: {
                    drawOnChartArea: false,
                }
            }
        }
    }
});
</script>

@endsection
