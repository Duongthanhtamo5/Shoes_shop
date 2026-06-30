@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark m-0">📊 Trung Tâm Điều Hành & Thống Kê</h4>
            <small class="text-muted">Xem nhanh báo cáo doanh thu, tình hình đơn hàng và biến động kho hàng của shoes_shop</small>
        </div>

        <form action="{{ request()->url() }}" method="GET" id="filterForm">
            <select name="filter" class="form-select form-select-sm fw-bold border-secondary shadow-sm" style="width: 180px;" onchange="document.getElementById('filterForm').submit();">
                <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>🌎 Tất cả thời gian</option>
                <option value="week" {{ $filter == 'week' ? 'selected' : '' }}>📅 Tuần này</option>
                <option value="month" {{ $filter == 'month' ? 'selected' : '' }}>📅 Tháng này</option>
                <option value="quarter" {{ $filter == 'quarter' ? 'selected' : '' }}>⏳ 1 Quý gần đây</option>
                <option value="half_year" {{ $filter == 'half_year' ? 'selected' : '' }}>⏳ 2 Quý gần đây</option>
            </select>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm rounded-3 border-start border-primary border-4 p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px;">Doanh Thu Thu Về</h6>
                        <h4 class="fw-bold text-primary m-0" style="font-size: 1.25rem;">{{ number_format($totalRevenue, 0, ',', '.') }}đ</h4>
                    </div>
                    <span class="fs-2">💰</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-3 border-start border-success border-4 p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px;">Tổng Đơn Đã Đặt</h6>
                        <h4 class="fw-bold text-success m-0" style="font-size: 1.25rem;">{{ $totalOrders }} đơn</h4>
                    </div>
                    <span class="fs-2">📦</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-3 border-start border-info border-4 p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px;">Mẫu Giày Đang Có</h6>
                        <h4 class="fw-bold text-info m-0" style="font-size: 1.25rem;">{{ $totalProducts }} kiểu</h4>
                    </div>
                    <span class="fs-2">👟</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-3 border-start border-warning border-4 p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px;">Tổng Số Đôi Trong Kho</h6>
                        <h4 class="fw-bold text-warning m-0" style="font-size: 1.25rem;">{{ $totalInventory ?? 0 }} đôi</h4>
                    </div>
                    <span class="fs-2">🏢</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-3 border-start border-danger border-4 p-3 h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px;">Số Đôi Giày Đã Hủy</h6>
                        <h4 class="fw-bold text-danger m-0" style="font-size: 1.25rem;">{{ $totalCanceled ?? 0 }} đôi</h4>
                    </div>
                    <span class="fs-2">❌</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-bottom py-3 fw-bold text-dark">
                    📈 Báo cáo doanh thu theo
                    @if($filter == 'week') tuần này
                    @elseif($filter == 'month') tháng này
                    @elseif($filter == 'quarter') quý gần đây
                    @else thời gian qua
                    @endif
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="min-height: 280px; width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-bottom py-3 fw-bold text-dark">
                    🔥 Sản phẩm bán chạy nhất
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($topProducts as $index => $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div class="text-truncate" style="max-width: 75%;">
                                    <span class="badge bg-dark me-2">{{ $index + 1 }}</span>
                                    <span class="fw-semibold text-dark">{{ $item->name }}</span>
                                </div>
                                <span class="badge bg-danger rounded-pill fw-bold">Đã bán: {{ $item->total_sold }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted">Chưa ghi nhận số liệu bán lẻ.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3 fw-bold text-dark">
            📋 Các đơn hàng mới phát sinh cần kiểm tra
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0" style="font-size: 13px;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Mã đơn</th>
                            <th>Tên khách hàng</th>
                            <th>Số điện thoại</th>
                            <th class="text-end">Thành tiền</th>
                            <th class="text-center">Tình trạng</th>
                            <th class="pe-3 text-center">Thời gian đặt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestOrders as $order)
                            <tr>
                                <td class="ps-3 fw-bold text-primary">#{{ $order->id }}</td>
                                <td class="fw-semibold">{{ $order->fullname ?? 'Khách mua nhanh' }}</td>
                                <td>{{ $order->phone ?? '---' }}</td>
                                <td class="text-end fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                                <td class="text-center">
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning text-dark px-2 py-1">Chờ duyệt</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success text-white px-2 py-1">Thành công</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-2 py-1">{{ $order->status }}</span>
                                    @endif
                                </td>
                                <td class="pe-3 text-center text-muted">{{ date('d/m/Y H:i', strtotime($order->created_at)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">📭 Hệ thống chưa có đơn hàng nào để hiển thị.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueMonths) !!},
            datasets: [{
                label: 'Doanh thu thu về (VNĐ)',
                data: {!! json_encode($revenueData) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.04)',
                borderWidth: 3,
                tension: 0.25,
                fill: true,
                pointBackgroundColor: '#0d6efd',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('vi-VN') + 'đ';
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
