@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">
    <div class="mb-4">
        <h4 class="fw-bold text-dark m-0">📤 Quản Lý Xuất Kho Hệ Thống</h4>
        <small class="text-muted">Ghi nhận xuất hủy giày lỗi, hỏng hoặc xuất trả nhà cung ứng và theo dõi biến động kho</small>
    </div>

    @if(session('message'))
        <div class="alert alert-success border-0 shadow-sm mb-3" style="color: green; background: #d4edda;">
            {{ session('message') }}
        </div>
    @endif
    @if(session('error_message'))
        <div class="alert alert-danger border-0 shadow-sm mb-3" style="color: red; background: #f8d7da;">
            {{ session('error_message') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-3">
            <ul class="m-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 border-start border-danger border-4">
                <div class="card-header bg-dark text-white fw-bold py-3">
                    📋 Tạo phiếu xuất kho thủ công
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.inventory.export.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Chọn mẫu giày xuất kho:</label>
                            <select name="product_id" class="form-select" required>
                                <option value="">-- Chọn sản phẩm --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Chọn kích cỡ (Size):</label>
                            <select name="size_id" class="form-select" required>
                                <option value="">-- Chọn size --</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->id }}">Size: {{ $size->size_number }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Số lượng xuất (đôi):</label>
                            <input type="number" name="quantity" class="form-control" min="1" placeholder="Nhập số lượng đôi cần xuất..." required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Lý do xuất kho / Ghi chú:</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="Ví dụ: Xuất hủy hàng lỗi, Xuất trả hàng nhà cung cấp..." required></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger px-4 fw-bold">📤 Xác nhận xuất kho</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-secondary text-white fw-bold py-3">
                    📜 Nhật ký biến động kho tổng hợp (Nhập & Xuất)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 140px;">Thời gian</th>
                                    <th>Sản phẩm mẫu giày</th>
                                    <th class="text-center" style="width: 80px;">Size</th>
                                    <th class="text-center" style="width: 100px;">Số lượng</th>
                                    <th class="text-center" style="width: 130px;">Hình thức</th>
                                    <th class="pe-3">Lý do / Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                    <tr>
                                        <td class="ps-3 text-muted">
                                            {{ date('H:i d/m/Y', strtotime($log->created_at)) }}
                                        </td>
                                        <td class="fw-semibold text-dark">👟 {{ $log->product_name }}</td>
                                        <td class="text-center"><span class="badge bg-light text-dark border">{{ $log->size_number }}</span></td>

                                        <td class="text-center fw-bold {{ $log->change_type == 'import' ? 'text-success' : 'text-danger' }}">
                                            {{ $log->change_type == 'import' ? '+' : '-' }}{{ $log->quantity }} đôi
                                        </td>

                                        <td class="text-center">
                                            @if($log->change_type == 'import')
                                                <span class="badge bg-success">📥 Nhập kho</span>
                                            @elseif($log->change_type == 'order_export')
                                                <span class="badge bg-primary">📦 Đơn bán</span>
                                            @else
                                                <span class="badge bg-danger">📤 Xuất hủy</span>
                                            @endif
                                        </td>
                                        <td class="pe-3 text-muted">{{ $log->note }}</td>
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
    </div>
</div>
@endsection
