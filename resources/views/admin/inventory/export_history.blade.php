@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark m-0">📤 Quản Lý Xuất Kho Hệ Thống</h4>
            <small class="text-muted">Xem lịch sử biến động kho và tạo nhanh phiếu xuất hủy, xuất trả hàng lỗi cho nhà CC</small>
        </div>
        <button type="button" class="btn btn-danger btn-sm shadow-sm fw-bold px-3" data-bs-toggle="modal" data-bs-target="#createExportModal">
            📤 Tạo Phiếu Xuất Kho
        </button>
    </div>

    @if (session('message'))
        <div class="alert alert-success border-0 shadow-sm mb-3" style="color: green; background: #d4edda;">
            {{ session('message') }}
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger border-0 shadow-sm mb-3" style="color: red; background: #f8d7da;">
            {{ session('error_message') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3" style="width: 160px;">Thời Gian</th>
                            <th>Sản Phẩm Mẫu Giày</th>
                            <th class="text-center" style="width: 100px;">Kích Cỡ</th>
                            <th class="text-center" style="width: 120px;">Số Lượng</th>
                            <th class="text-center" style="width: 150px;">Hình Thức</th>
                            <th class="pe-3">Chi Tiết / Lý Do Xuất Kho</th>
                        </tr>
                    </thead>
                    <tbody>
    @forelse($logs as $log)
        <tr>
            <td class="ps-3 text-secondary" style="font-size: 13px;">
                {{ date('H:i d/m/Y', strtotime($log->created_at)) }}
            </td>
            <td class="fw-bold text-dark">👟 {{ $log->product_name }}</td>
            <td class="text-center"><span class="badge bg-secondary">Size {{ $log->size_number }}</span></td>

            <td class="text-center fw-bold {{ $log->change_type == 'import' ? 'text-success' : 'text-danger' }}">
                {{ $log->change_type == 'import' ? '+' : '-' }}{{ $log->quantity }} đôi
            </td>

            <td class="text-center">
                @if($log->change_type == 'import')
                    <span class="badge bg-success">📥 Nhập kho</span>
                @elseif($log->change_type == 'order_export')
                    <span class="badge bg-primary">📦 Đơn bán hàng</span>
                @else
                    <span class="badge bg-danger">📤 Xuất thủ công</span>
                @endif
            </td>
            <td class="pe-3 text-muted" style="font-size: 13px;">{{ $log->note }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center py-5 text-muted">📭 Chưa có dữ liệu lịch sử biến động kho nào.</td>
        </tr>
    @endforelse
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createExportModal" tabindex="-1" aria-labelledby="createExportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold" id="createExportModalLabel">📤 Tạo Phiếu Xuất Kho Thủ Công</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.inventory.export.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Chọn mẫu giày xuất kho:</label>
                        <select name="product_id" class="form-select form-select-sm" required>
                            <option value="">-- Chọn sản phẩm giày --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Chọn kích cỡ (Size):</label>
                        <select name="size_id" class="form-select form-select-sm" required>
                            <option value="">-- Chọn size số --</option>
                            @foreach($sizes as $size)
                                <option value="{{ $size->id }}">Size: {{ $size->size_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Số lượng đôi xuất:</label>
                        <input type="number" name="quantity" class="form-control form-control-sm" min="1" placeholder="Nhập số lượng xuất..." required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Lý do xuất kho (Trả nhà CC / Hủy hàng hỏng):</label>
                        <textarea name="reason" class="form-control form-control-sm" rows="3" placeholder="Ví dụ: Xuất trả hàng lỗi hỏng đế cho nhà cung cấp, tiêu hủy mẫu rách..." required></textarea>
                    </div>

                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-sm btn-danger px-4 fw-bold">📤 Xác nhận xuất</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
