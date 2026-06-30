@extends('client.layouts.master')

@section('title', 'SHOES SHOP - Giỏ Hàng Của Bạn')

@section('content')
    <div class="container py-5" style="min-height: 75vh;">

        <div class="mb-4">
            <a href="{{ route('home') }}" class="btn btn-outline-dark fw-semibold shadow-sm">
                ⬅️ Tiếp tục mua sắm
            </a>
        </div>

        <h3 class="fw-bold mb-4">🛒 Giỏ Hàng Của Bạn</h3>

        @if($cartItems->isEmpty())
            <div class="text-center py-5 bg-white rounded shadow-sm border">
                <p class="text-muted m-0">📭 Giỏ hàng của bạn đang trống rỗng. Hãy quay lại mua sắm nhé!</p>
                <a href="{{ route('home') }}" class="btn btn-success btn-sm mt-3 fw-bold">Quay lại trang chủ</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="table-responsive bg-white p-3 rounded shadow-sm border">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Size</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr id="cart-row-{{ $item->id }}">
                                    <td class="fw-bold text-dark">{{ $item->product_name }}</td>
                                    <td><span class="badge bg-light text-dark border">Size {{ $item->size_number }}</span></td>
                                    <td>{{ number_format($item->product_price, 0, ',', '.') }}đ</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width: 110px;">
                                            <button class="btn btn-outline-secondary btn-change-qty" type="button" data-id="{{ $item->id }}" data-action="decrease">-</button>
                                            <input type="text" class="form-control text-center bg-white fw-bold" id="qty-input-{{ $item->id }}" value="{{ $item->quantity }}" readonly style="max-width: 45px;">
                                            <button class="btn btn-outline-secondary btn-change-qty" type="button" data-id="{{ $item->id }}" data-action="increase">+</button>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold text-danger">
                                        <span id="subtotal-{{ $item->id }}">{{ number_format($item->product_price * $item->quantity, 0, ',', '.') }}đ</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-white p-4 rounded shadow-sm border">
                        <h5 class="fw-bold mb-3">Tóm tắt đơn hàng</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tổng tiền sản phẩm:</span>
                            <span class="fw-bold text-danger fs-5">{{ number_format($totalPrice, 0, ',', '.') }}đ</span>
                        </div>
                       <a href="{{ route('checkout.index') }}" class="btn btn-success w-100 fw-bold py-2 shadow-sm">
                        Tiến hành đặt hàng</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
    document.querySelectorAll('.btn-change-qty').forEach(button => {
        button.addEventListener('click', function() {
            const cartId = this.getAttribute('data-id');
            const action = this.getAttribute('data-action');
            const priceText = this.closest('tr').querySelector('td:nth-child(3)').innerText;
            const productPrice = parseInt(priceText.replace(/[^0-9]/g, ''));

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('cart_id', cartId);
            formData.append('action', action);

            fetch('{{ route("cart.updateQuantity") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    if (data.deleted) {
                        document.getElementById(`cart-row-${cartId}`).remove();
                        location.reload();
                    } else {
                        document.getElementById(`qty-input-${cartId}`).value = data.new_quantity;
                        const newSubtotal = productPrice * data.new_quantity;
                        document.getElementById(`subtotal-${cartId}`).innerText = newSubtotal.toLocaleString('vi-VN') + 'đ';
                    }
                    document.querySelector('.col-lg-4 .text-danger').innerText = data.total_price;
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Lỗi:', error);
                alert('⚠️ Không thể cập nhật số lượng vào lúc này!');
            });
        });
    });
   </script>
113 @endpush
