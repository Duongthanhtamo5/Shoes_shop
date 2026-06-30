@extends('admin.layouts.main')

@section ('content')

@if (session('message') || session('success'))
    <div class="alert alert-success" style="color: green; background: #d4edda; padding: 6px 12px; margin-bottom: 15px; border-radius: 5px; font-size: 13px;">
        {{ session('message') ?? session('success') }}
    </div>
@endif

<div style="max-width: 95%; margin: 0 auto; font-size: 14px;">

   <h1 class="mb-3 fs-4 fw-bold">
    Danh sách sản phẩm
   </h1>

   <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
       <a href="{{route('admin.products.create')}}" class="btn btn-sm btn-primary m-0">+ Thêm sản phẩm</a>

       <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2" style="max-width: 400px; width: 100%;">
           <div class="input-group input-group-sm">
               <input type="text"
                      name="search"
                      class="form-control"
                      placeholder="Tìm theo ID hoặc tên sản phẩm..."
                      value="{{ request('search') }}">

               <button type="submit" class="btn btn-dark">🔍 Tìm</button>

               @if(request('search'))
                   <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Xóa</a>
               @endif
           </div>
       </form>
   </div>

    <table class="table table-bordered table-sm align-middle">
       <thead class="table-light">
        <tr>
            <th style="width: 5%;">ID</th>
            <th style="width: 8%; text-align: center;">Ảnh</th> <th>Tên Sản Phẩm</th>
            <th>Thương Hiệu</th>
            <th>Giá</th>
            <th class="text-center">Tổng Tồn Kho</th>
            <th>Trạng Thái</th>
            <th style="width: 15%;">Hành Động</th>
        </tr>
       </thead>

       <tbody>
        @forelse($products as $product)
          <tr>
                <td>{{ $product->id }}</td>

                <td class="text-center">
                    @if($product->img)
                        <img src="{{ $product->img }}"
                             alt="{{ $product->name }}"
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #e3e6f0; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
                    @else
                        <span class="text-muted small">Không ảnh</span>
                    @endif
                </td>

                <td class="fw-semibold">
                    <a href="javascript:void(0);"
                       class="text-decoration-none text-dark hover-primary view-history-btn"
                       data-product-id="{{ $product->id }}"
                       data-product-name="{{ $product->name }}"
                       title="Xem nhanh lịch sử nhập kho sản phẩm này">
                        👟 {{ $product->name }}
                    </a>
                </td>
                <td>{{ $product->brand_name ?? 'Không có thương hiệu'}}</td>
                <td class="text-danger fw-bold">{{ number_format($product->price) }}đ</td>

                <td class="text-center fw-bold">
                    @if($product->total_inventory > 0)
                        <span class="text-dark">{{ number_format($product->total_inventory) }}</span>
                    @else
                        <span class="badge bg-secondary">Hết hàng</span>
                    @endif
                </td>

                <td>
                    @if($product->status == 'active')
                    <span class="badge bg-success">Đang bán</span>
                    @else
                    <span class="badge bg-danger">Dừng bán</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning" style="font-size: 12px; padding: 2px 6px;"> cập nhật</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        style="font-size: 12px; padding: 2px 6px;"
                        onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này và tất cả các size thuộc về nó không?')">
                        xóa
                    </button>
                </form></td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    {{ request('search') ? '📭 Không tìm thấy sản phẩm nào phù hợp với từ khóa!' : 'Chưa có sản phẩm' }}
                </td>
            </tr>
        @endforelse
       </tbody>
    </table>
</div>

<div class="modal fade" id="importHistoryModal" tabindex="-1" aria-labelledby="importHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white py-3">
                <h5 class="modal-title fw-bold" id="importHistoryModalLabel">📥 Lịch Sử Nhập Kho Chi Tiết</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom">
                    <span class="text-secondary small fw-bold">Sản phẩm mẫu giày:</span>
                    <h5 class="m-0 text-dark fw-bold" id="modalProductName">👟 Tên sản phẩm</h5>
                </div>
                <div class="table-responsive" style="max-height: 380px;">
                    <table class="table table-hover align-middle m-0" style="font-size: 13px;">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3">Thời gian</th>
                                <th class="text-center">Kích cỡ</th>
                                <th class="text-end">Giá nhập</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Tổng tiền</th>
                                <th class="pe-3 text-end">Người nhập</th>
                            </tr>
                        </thead>
                        <tbody id="modalHistoryContent">
                            </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-secondary px-4 shadow-sm" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.view-history-btn');
    const modal = new bootstrap.Modal(document.getElementById('importHistoryModal'));
    const productNameHeading = document.getElementById('modalProductName');
    const contentBody = document.getElementById('modalHistoryContent');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');

            productNameHeading.innerHTML = `👟 ${productName} (ID: #${productId})`;
            contentBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-success me-2"></div> Đang tải dữ liệu lịch sử nhập kho...</td></tr>';
            modal.show();

            fetch(`/admin/inventory/import-history-ajax?product_id=${productId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Mạng có sự cố hoặc route không tồn tại');
                }
                return response.json();
            })
            .then(data => {
                contentBody.innerHTML = data.html;
            })
            .catch(error => {
                console.error('Lỗi AJAX:', error);
                contentBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-3">⚠️ Có lỗi xảy ra trong quá trình tải dữ liệu lịch sử!</td></tr>';
            });
        });
    });
});
</script>
@endsection
