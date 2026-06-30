@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">
    <div class="mb-4">
        <h4 class="fw-bold text-dark m-0">📏 Thống Kê & Quản Lý Toàn Bộ Kích Cỡ</h4>
        <small class="text-muted">Xem nhanh các mẫu giày và số lượng tồn kho theo từng size</small>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert" style="color: green; background: #d4edda; padding: 8px 12px; border-radius: 5px; font-size: 13px;">
            ✨ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="float: right; background: none; border: none; font-weight: bold;">X</button>
        </div>
    @endif

    <div class="row">
        @foreach($sizes as $size)
            <div class="col-md-6 col-lg-4 mb-4">
                <form action="{{ route('admin.sizes.update_prices') }}" method="POST">
                    @csrf
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                            <span class="fs-5 fw-bold">👟 SIZE: {{ $size->size_number }}</span>
                            <span class="badge bg-warning text-dark fw-bold">
                                Tồn tổng: {{ isset($sizeDetails[$size->id]) ? $sizeDetails[$size->id]->sum('inventory') : 0 }} đôi
                            </span>
                        </div>

                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @if(isset($sizeDetails[$size->id]) && $sizeDetails[$size->id]->isNotEmpty())
                                    @foreach($sizeDetails[$size->id] as $detail)
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div class="me-2" style="max-width: 65%;">
                                                <span class="fw-semibold text-dark d-block" style="font-size: 14px;">{{ $detail->product_name }}</span>

                                                <div class="input-group input-group-sm mt-1" style="display: flex; align-items: center;">
                                                    <input type="number"
                                                           name="prices[{{ $detail->id }}]"
                                                           value="{{ intval($detail->price) }}"
                                                           class="form-control form-control-sm fw-bold text-danger"
                                                           style="max-width: 100px; font-size: 13px; padding: 2px 5px;"
                                                           min="0" required>
                                                    <span style="font-size: 12px; margin-left: 4px;" class="text-muted">đ</span>
                                                </div>
                                            </div>

                                            @if($detail->inventory <= 5)
                                                <span class="badge bg-danger rounded-pill">Sắp hết: {{ $detail->inventory }} đôi</span>
                                            @else
                                                <span class="badge bg-success rounded-pill">Còn: {{ $detail->inventory }} đôi</span>
                                            @endif
                                        </li>
                                    @endforeach

                                    <div class="p-2 bg-light text-end border-top">
                                        <button type="submit" class="btn btn-sm btn-primary fw-bold" style="font-size: 12px; padding: 3px 10px;">
                                            💾 Lưu giá Size {{ $size->size_number }}
                                        </button>
                                    </div>
                                @else
                                    <li class="list-group-item text-center py-4 text-muted fs-7">
                                        📭 Hiện chưa có mẫu giày nào kích hoạt size này.
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
