@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">
    <div class="d-flex align-items-center justify-content-between mb-4 no-print">
        <div>
            <h4 class="fw-bold text-dark m-0">👟 Báo Cáo Sản Phẩm Bán Ra</h4>
            <small class="text-muted">Thống kê chi tiết số lượng đôi giày và các kích cỡ được ưa chuộng nhất</small>
        </div>
        <button onclick="window.print()" class="btn btn-success shadow-sm">🖨️ In Báo Cáo (PDF)</button>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4 no-print">
        <div class="card-body">
            <form action="{{ route('admin.reports.products') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Từ ngày:</label>
                    <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Đến ngày:</label>
                    <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-dark w-100">🔎 Lọc dữ liệu</button>
                </div>
            </form>
        </div>
    </div>

    <div class="text-center my-3 print-only">
        <h3 class="fw-bold text-uppercase">BÁO CÁO CHI TIẾT SẢN PHẨM GIÀY BÁN CHẠY</h3>
        <p>Khoảng thời gian: Từ {{ date('d/m/Y', strtotime($fromDate)) }} đến {{ date('d/m/Y', strtotime($toDate)) }}</p>
        <hr>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <table class="table table-bordered align-middle m-0 text-center" style="font-size: 13px;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 8%">STT</th>
                        <th class="text-start" style="width: 45%">Tên sản phẩm (Mẫu giày)</th>
                        <th style="width: 12%">Kích cỡ (Size)</th>
                        <th style="width: 15%">Số lượng bán</th>
                        <th class="text-end" style="width: 20%">Tổng doanh thu sản phẩm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productSales as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start fw-semibold text-dark">{{ $row->product_name }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $row->product_size }}</span></td>
                            <td class="fw-bold text-primary">{{ $row->total_quantity }} đôi</td>
                            <td class="text-end fw-bold text-danger">{{ number_format($row->total_amount, 0, ',', '.') }}đ</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-muted">Không tìm thấy dữ liệu tiêu thụ sản phẩm nào trong mốc thời gian này.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        .sidebar, .navbar-admin, footer { display: none !important; }
        .main-content { padding: 0 !important; }
        .print-only { display: block !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
    .print-only { display: none; }
</style>
@endsection
