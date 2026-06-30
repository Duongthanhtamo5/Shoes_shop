@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">

    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark m-0">👟 Thống Kê Dòng Sản Phẩm Theo Thương Hiệu</h4>
            <small class="text-muted">Xem nhanh danh sách các mẫu giày được phân loại theo từng hãng sản xuất</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addBrandModal">
            ➕ Thêm thương hiệu mới
        </button>
    </div>

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="color: green; background: #d4edda; border-color: #c3e6cb; padding: 8px 15px; font-size: 14px; margin-bottom: 20px; border-radius: 6px;">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <div class="row">
        @foreach($brands as $brand)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                        <span class="fs-5 fw-bold text-uppercase">🔥 {{ $brand->name }}</span>
                        <span class="badge bg-info text-dark fw-bold">
                            {{ isset($brandProducts[$brand->id]) ? $brandProducts[$brand->id]->count() : 0 }} mẫu giày
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @if(isset($brandProducts[$brand->id]) && $brandProducts[$brand->id]->isNotEmpty())
                                @foreach($brandProducts[$brand->id] as $product)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <div class="me-2 text-truncate" style="max-width: 70%;">
                                            <span class="fw-semibold text-dark d-block text-truncate" style="font-size: 14px;" title="{{ $product->name }}">
                                                {{ $product->name }}
                                            </span>
                                            <small class="text-danger fw-bold">{{ number_format($product->price, 0, ',', '.') }}đ</small>
                                        </div>

                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning" style="font-size: 11px; padding: 2px 6px;">
                                            ✏️ Sửa
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li class="list-group-item text-center py-5 text-muted fs-7">
                                    📭 Thương hiệu này chưa có sản phẩm nào.
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="addBrandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="addBrandModalLabel">🔥 Tạo Thương Hiệu Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.brands.store') }}" method="POST">
                @csrf
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Tên thương hiệu <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Ví dụ: Nike, Adidas, Puma..." required autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-sm">Lưu dữ liệu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
