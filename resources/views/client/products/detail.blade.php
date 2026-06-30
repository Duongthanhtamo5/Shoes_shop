@extends('client.layouts.master')

@section('title', $product->name . ' - SHOES SHOP')

@section('styles')
<style>
    body { background-color: #f8f9fa; }
    .detail-card { border: none; border-radius: 15px; background-color: #ffffff; }

    /* ĐỒNG BỘ ĐÃ SỬA: Chuyển sang object-fit: contain để hiện rõ toàn bộ đôi giày không bị cắt góc */
    .product-detail-img {
        height: 450px;
        width: 100%;
        object-fit: contain;
        background-color: #f8f9fa;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    .size-badge-radio input[type="radio"] { display: none; }
    .size-badge-radio label { cursor: pointer; padding: 10px 20px; border: 1px solid #dee2e6; border-radius: 8px; font-weight: 600; transition: all 0.2s; }
    .size-badge-radio input[type="radio"]:checked + label { background-color: #198754; color: #ffffff; border-color: #198754; box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3); }
</style>
@endsection

@section('content')
    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none text-secondary fw-semibold">⬅️ Quay lại danh sách sản phẩm</a>
        </div>

        <div class="card detail-card shadow-sm p-4">
            <div class="row g-5">
                <div class="col-md-6 text-center">
                    <img src="{{ !empty($product->img) ? $product->img : 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600' }}"
                         class="product-detail-img shadow-sm"
                         alt="{{ $product->name }}"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600';">
                </div>

                <div class="col-md-6 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-dark mb-2 text-uppercase font-monospace px-2 py-1">👟 {{ $product->brand_name ?? 'Shoes Shop' }}</span>
                        <h2 class="fw-bold text-dark mb-1">{{ $product->name }}</h2>
                        <p class="text-muted small mb-3">Mã sản phẩm: <span class="fw-bold">#{{ $product->id }}</span></p>

                        <div class="h3 fw-bold text-danger mb-4" id="product-display-price">
                            {{ isset($product->price) ? number_format($product->price, 0, ',', '.') . 'đ' : 'Liên hệ' }}
                        </div>

                        <hr class="text-muted mb-4">

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary mb-2">📐 Chọn kích cỡ (Size giày):</label>
                            <div class="d-flex flex-wrap gap-2">
                                @forelse($sizes as $size)
                                    @if($size->inventory > 0)
                                        <div class="size-badge-radio">
                                            <input type="radio" name="size_id" id="size_{{ $size->size_id }}"
                                                   value="{{ $size->size_id }}"
                                                   data-price="{{ $size->price }}"
                                                   autocomplete="off">
                                            <label for="size_{{ $size->size_id }}">
                                                Size {{ $size->size_number }}
                                                <small class="d-block text-muted text-center" style="font-size: 10px; font-weight: normal;">(Còn {{ $size->inventory }})</small>
                                            </label>
                                        </div>
                                    @else
                                        <div class="position-relative">
                                            <button class="btn btn-outline-secondary disabled border-dashed" style="opacity: 0.5; padding: 10px 20px;">
                                                Size {{ $size->size_number }}
                                                <small class="d-block text-danger" style="font-size: 9px;">Hết hàng</small>
                                            </button>
                                        </div>
                                    @endif
                                @empty
                                    <p class="text-warning small m-0">⚠️ Mẫu giày này hiện chưa được xếp size bán lẻ. Vui lòng quay lại sau!</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary mb-1">📝 Mô tả sản phẩm:</label>
                            <div class="text-dark bg-light p-3 rounded-3" style="font-size: 14px; line-height: 1.6;">
                                {!! $product->detail ?? 'Chưa có mô tả chi tiết cho sản phẩm này.' !!}
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <form id="add-to-cart-form">
                            <div class="row g-2">
                                <div class="col-8">
                                    <button type="button" id="btn-submit-cart" class="btn btn-success btn-lg w-100 fw-bold py-3 shadow-sm" {{ $sizes->where('inventory', '>', 0)->isEmpty() ? 'disabled' : '' }}>
                                        🛒 THÊM VÀO GIỎ HÀNG
                                    </button>
                                </div>
                                <div class="col-4">
                                    <a href="{{ route('home') }}" class="btn btn-outline-dark btn-lg w-100 py-3 fw-semibold">Quay lại</a>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sizeRadios = document.querySelectorAll('input[name="size_id"]');
    const priceDisplay = document.getElementById('product-display-price');

    sizeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const sizePrice = this.getAttribute('data-price');
            if (sizePrice) {
                const formattedPrice = new Intl.NumberFormat('vi-VN').format(sizePrice) + 'đ';
                priceDisplay.innerText = formattedPrice;
            }
        });
    });

    document.getElementById('btn-submit-cart').addEventListener('click', function() {
        const selectedSize = document.querySelector('input[name="size_id"]:checked');

        if (!selectedSize) {
            alert('📐 Vui lòng chọn kích cỡ (Size giày) trước khi bấm thêm vào giỏ hàng nhé!');
            return;
        }

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('product_id', '{{ $product->id }}');
        formData.append('size_id', selectedSize.value);
        formData.append('quantity', 1);

        fetch('/cart/add', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                document.getElementById('cart-badge').innerText = data.cart_count;
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Lỗi chi tiết:', error);
            alert('⚠️ Có lỗi xảy ra trong quá trình thêm sản phẩm vào giỏ!');
        });
    });
});
</script>
@endpush
