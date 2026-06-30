@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold text-dark mb-4">📥 NHẬP KHO SẢN PHẨM</h3>

    @if(session('message'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-secondary mb-3">Tạo phiếu nhập</h5>

                    <form action="{{ route('admin.inventory.import.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Chọn sản phẩm</label>
                            <select name="product_id" class="form-select form-select-sm" required>
                                <option value="">-- Chọn sản phẩm --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Chọn Kích cỡ (Size)</label>
                            <select name="size_id" class="form-select form-select-sm" required>
                                <option value="">-- Chọn size --</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->id }}">Size {{ $size->size_number }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Số lượng nhập</label>
                            <input type="number" name="quantity" class="form-control form-control-sm" min="1" placeholder="Ví dụ: 50" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Giá nhập lẻ (Giá vốn)</label>
                            <input type="number" name="price" class="form-control form-control-sm" min="0" placeholder="Ví dụ: 350000" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ghi chú phiếu nhập</label>
                            <textarea name="note" class="form-control form-control-sm" rows="2" placeholder="Nhập nhà cung cấp, lý do nhập..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold py-2">📥 Xác nhận nhập kho</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <div class="p-3 border-bottom">
                        <h5 class="fw-bold text-dark m-0">⌛ 10 Lịch sử nhập kho gần nhất</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Thời gian</th>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Size</th>
                                    <th class="text-end">Giá nhập</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="pe-3">Người thực hiện</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                    <tr>
                                        <td class="ps-3 text-muted">{{ date('H:i d/m/Y', strtotime($log->log_date)) }}</td>
                                        <td class="fw-bold text-dark">{{ $log->product_name }}</td>
                                        <td class="text-center"><span class="badge bg-light text-dark border">Size {{ $log->size_number }}</span></td>
                                        <td class="text-end fw-bold text-primary">{{ number_format($log->price, 0, ',', '.') }}đ</td>
                                        <td class="text-center fw-bold text-success">+{{ $log->quantity }}</td>
                                        <td class="pe-3 text-secondary">👤 {{ $log->user_name ?? 'Hệ thống (Admin)' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">📭 Chưa có lịch sử phiếu nhập nào.</td>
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
