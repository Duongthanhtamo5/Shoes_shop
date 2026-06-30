@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">
    <div class="mb-4">
        <h4 class="fw-bold text-dark m-0">⚙️ Nhật Ký Hoạt Động Hệ Thống</h4>
        <small class="text-muted">Theo dõi và phân loại lịch sử vận hành toàn diện bao gồm Nhập kho, Xuất kho và Hủy hoàn đơn hàng</small>
    </div>

    <ul class="nav nav-tabs border-bottom-0 mb-3" id="logTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link text-secondary fw-semibold border-0 {{ $currentTab == 'all' ? 'active bg-dark text-white rounded-2' : '' }}"
               href="{{ route('system_logs.index', ['tab' => 'all']) }}">🌐 Tất cả hoạt động</a>
        </li>

        
    </ul>

    <div class="card border-0 shadow-sm rounded-3 mb-3">
        <div class="card-body p-3">
            <form action="{{ route('system_logs.index') }}" method="GET" class="row g-2">
                <input type="hidden" name="tab" value="{{ $currentTab }}">

                <div class="col-md-6">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Tìm nhanh theo tên sản phẩm trong phần này..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary btn-sm w-100 fw-semibold">🔍 Lọc dữ liệu</button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('system_logs.index', ['tab' => $currentTab]) }}" class="btn btn-light btn-sm w-100 border text-secondary">Xóa</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0" style="font-size: 13px;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 15%">Thời gian</th>
                            <th style="width: 32%">Sản phẩm liên quan</th>
                            <th class="text-center" style="width: 8%">Size</th>
                            <th class="text-center" style="width: 15%">Phân loại hành động</th>
                            <th class="text-center" style="width: 10%">Biến động</th>
                            <th class="text-end" style="width: 10%">Giá trị (1 đôi)</th>
                            <th class="pe-3" style="width: 10%">Tài khoản</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="ps-3 text-muted">
                                    {{ !empty($log->log_date) ? date('H:i - d/m/Y', strtotime($log->log_date)) : 'Chưa rõ' }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $log->product_name }}</div>
                                    @if($log->note)
                                        <small class="text-muted d-block" style="font-size: 11px; font-style: italic;">📝 Ghi chú: {{ $log->note }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $log->size_number }}</span>
                                </td>
                                <td class="text-center">
                                    @if($log->change_type == 'import')
                                        <span class="badge bg-success text-white px-2 py-1" style="font-size: 11px;">📥 Nhập kho hàng</span>
                                    @elseif($log->change_type == 'order')
                                        <span class="badge bg-primary text-white px-2 py-1" style="font-size: 11px;">📤 Duyệt xuất đơn</span>
                                    @else
                                        <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 11px;">🔄 Hủy đơn hoàn hàng</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold {{ $log->change_type == 'import' || $log->change_type == 'cancel_order' ? 'text-success' : 'text-danger' }}">
                                    {{ $log->change_type == 'import' || $log->change_type == 'cancel_order' ? '+' : '-' }}{{ $log->quantity }}
                                </td>
                                <td class="text-end fw-semibold text-secondary">
                                    {{ !empty($log->price) ? number_format($log->price, 0, ',', '.') . 'đ' : '---' }}
                                </td>
                                <td class="pe-3 text-secondary">
                                    👤 {{ $log->user_name ?? 'Hệ thống (Tự động)' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    📭 Không tìm thấy bản ghi nhật ký nào trong mục này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($logs->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-end">
                {!! $logs->appends(request()->query())->links('pagination::bootstrap-5') !!}
            </div>
        @endif
    </div>
</div>
@endsection
