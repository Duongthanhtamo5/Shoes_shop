@extends('admin.layouts.main')

@section('content')
<link rel="stylesheet" href="{{ asset('css/thongke.css') }}">

<div class="container-fluid px-3">
    <div class="d-flex align-items-center justify-content-between mb-4 no-print">
        <div>
            <h4 class="fw-bold text-dark m-0">📋 Báo Cáo Thống Kê Doanh Thu</h4>
            <small class="text-muted">Phân tích hiệu quả kinh doanh, chi phí và lợi nhuận theo chu kỳ</small>
        </div>
        <button onclick="window.print()" class="btn btn-success shadow-sm">🖨️ In Báo Cáo (PDF)</button>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4 no-print">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.reports.revenue', ['filter_type' => 'today']) }}" class="btn btn-sm {{ $filterType == 'today' ? 'btn-primary' : 'btn-outline-secondary' }}">📅 Hôm nay</a>
                    <a href="{{ route('admin.reports.revenue', ['filter_type' => 'week']) }}" class="btn btn-sm {{ $filterType == 'week' ? 'btn-primary' : 'btn-outline-secondary' }}">📆 Tuần này</a>
                    <a href="{{ route('admin.reports.revenue', ['filter_type' => 'month']) }}" class="btn btn-sm {{ $filterType == 'month' ? 'btn-primary' : 'btn-outline-secondary' }}">📊 Tháng này</a>
                    <a href="{{ route('admin.reports.revenue', ['filter_type' => 'year']) }}" class="btn btn-sm {{ $filterType == 'year' ? 'btn-primary' : 'btn-outline-secondary' }}">👑 Năm nay</a>

                    <button type="button" id="btn-custom-date" class="btn btn-sm {{ $filterType == 'custom' ? 'btn-primary' : 'btn-outline-secondary' }}">⚙️ Tùy chọn ngày</button>
                </div>
            </div>

            <div id="form-custom-date" class="mt-3 border-top pt-3" style="{{ $filterType == 'custom' ? '' : 'display: none;' }}">
                <form action="{{ route('admin.reports.revenue') }}" method="GET" class="row g-3 align-items-end m-0">
                    <input type="hidden" name="filter_type" value="custom">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Từ ngày:</label>
                        <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Đến ngày:</label>
                        <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-sm btn-dark w-100">🔎 Lọc dữ liệu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="text-center my-3 print-only">
        <h3 class="fw-bold text-uppercase">BÁO CÁO KẾT QUẢ KINH DOANH CHI TIẾT</h3>
        <p>Thời gian thống kê: Từ {{ date('d/m/Y', strtotime($fromDate)) }} đến {{ date('d/m/Y', strtotime($toDate)) }}</p>
        <hr>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded-3 shadow-sm border-start border-primary border-4 h-100">
                <span class="text-muted small fw-bold text-uppercase d-block mb-1">💰 Tổng Doanh Thu</span>
                <h4 class="fw-bold text-primary m-0">{{ number_format($totalRevenue, 0, ',', '.') }}đ</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded-3 shadow-sm border-start border-success border-4 h-100">
                <span class="text-muted small fw-bold text-uppercase d-block mb-1">🔥 Lợi Nhuận</span>
                <h4 class="fw-bold text-success m-0">{{ number_format($totalProfit, 0, ',', '.') }}đ</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded-3 shadow-sm border-start border-dark border-4 h-100">
                <span class="text-muted small fw-bold text-uppercase d-block mb-1">📦 Số Đơn Thành Công</span>
                <h4 class="fw-bold text-dark m-0">{{ $totalOrders }} đơn</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 bg-white border rounded-3 shadow-sm border-start border-warning border-4 h-100">
                <span class="text-muted small fw-bold text-uppercase d-block mb-1">👟 Số Giày Đã Bán</span>
                <h4 class="fw-bold text-warning m-0">{{ $totalShoesSold ?? 0 }} đôi</h4>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3 text-center fw-bold text-dark">
                    Biểu đồ cơ cấu Doanh thu & Lợi nhuận thực tế
                </div>
                <div class="card-body d-flex justify-content-center align-items-center p-4">
                    @if($totalRevenue > 0)
                        <div style="width: 280px; height: 280px;">
                            <canvas id="profitPieChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            📭 Không có dữ liệu kinh doanh trong chu kỳ này để vẽ biểu đồ.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Xử lý logic ẩn/hiện Form chọn ngày độc lập khi bấm nút "Tùy chọn ngày"
    document.getElementById('btn-custom-date').addEventListener('click', function() {
        const form = document.getElementById('form-custom-date');
        if (form.style.display === 'none') {
            form.style.display = 'block';
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-primary');
        } else {
            form.style.display = 'none';
            if('{{ $filterType }}' !== 'custom') {
                this.classList.remove('btn-primary');
                this.classList.add('btn-outline-secondary');
            }
        }
    });
</script>

@if($totalRevenue > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 2. Vẽ biểu đồ hình tròn nếu có dữ liệu doanh thu phát sinh
    const ctx = document.getElementById('profitPieChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Lợi nhuận thực tế', 'Chi phí vốn sản phẩm'],
            datasets: [{
                data: [{{ $totalProfit }}, {{ $totalCost }}],
                backgroundColor: ['#198754', '#dc3545'],
                borderWidth: 2,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 15, font: { size: 12 } }
                }
            }
        }
    });
</script>
@endif

@endsection
