@extends('client.layouts.master')

@section('title', 'Thanh Toán Đơn Hàng')

@section('content')
<div class="container py-5" style="min-height: 75vh;">
    <h3 class="fw-bold mb-4">💳 TIẾN HÀNH THANH TOÁN</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('checkout.placeOrder') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="bg-white p-4 rounded shadow-sm border mb-4">
                    <h5 class="fw-bold mb-4 text-secondary">📋 Thông Tin Nhận Hàng</h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Họ và tên người nhận <span class="text-danger">*</span></label>
                        <input type="text" name="receiver_name" class="form-control @error('receiver_name') is-invalid @enderror" value="{{ old('receiver_name') }}" placeholder="Nhập tên người nhận...">
                        @error('receiver_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" name="receiver_phone" class="form-control @error('receiver_phone') is-invalid @enderror" value="{{ old('receiver_phone') }}" placeholder="Nhập số điện thoại...">
                        @error('receiver_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Địa chỉ nhận hàng <span class="text-danger">*</span></label>
                        <input type="text" name="receiver_address" class="form-control @error('receiver_address') is-invalid @enderror" value="{{ old('receiver_address') }}" placeholder="Số nhà, tên đường, phường/xã...">
                        @error('receiver_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ghi chú đơn hàng</label>
                        <textarea name="note" class="form-control" rows="3" placeholder="Ghi chú thêm (nếu có)..."></textarea>
                    </div>
                </div>

                <div class="bg-white p-4 rounded shadow-sm border">
                    <h5 class="fw-bold mb-4 text-secondary">💳 Phương Thức Thanh Toán</h5>

                    <div class="form-check p-3 rounded border mb-2 dynamic-payment-option" style="cursor: pointer;">
                        <input class="form-check-input ms-1" type="radio" name="payment_method" id="method_cod" value="COD" checked>
                        <label class="form-check-label fw-semibold text-dark ms-2" for="method_cod">
                            💵 Thanh toán khi nhận hàng (COD)
                        </label>
                    </div>

                    <div class="form-check p-3 rounded border dynamic-payment-option" style="cursor: pointer;">
                        <input class="form-check-input ms-1" type="radio" name="payment_method" id="method_qr" value="BANK_TRANSFER">
                        <label class="form-check-label fw-semibold text-dark ms-2" for="method_qr">
                            🏦 Chuyển khoản qua mã QR Ngân Hàng
                        </label>
                    </div>

                    <div id="qr_payment_area" class="text-center p-3 border rounded mt-3 bg-light d-none">
                        <p class="fw-bold text-primary mb-2">Mở App Ngân Hàng Quét Mã QR Để Thanh Toán</p>
                        <img id="vietqr_image" src="https://img.vietqr.io/image/VCB-9352077311-compact2.jpg?amount={{ (int)$totalPrice }}&addInfo=Thanh%20toan%20don%20hang&accountName=DUONG%20THANH%20TAM" class="img-fluid rounded border shadow-sm my-2" style="max-width: 250px;" alt="VietQR Payment">
                        <div class="alert alert-warning small m-0 mt-2 text-start py-2">
                            <strong>Lưu ý:</strong> Vui lòng quét mã và thực hiện chuyển khoản số tiền <b>{{ number_format($totalPrice, 0, ',', '.') }}đ</b> trước khi bấm nút xác nhận đặt hàng bên cạnh.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white p-4 rounded shadow-sm border">
                    <h5 class="fw-bold mb-4 text-secondary">🛍️ Tóm Tắt Đơn Hàng</h5>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr>
                                    <td>
                                        <span class="fw-semibold text-dark d-block">{{ $item->product_name }}</span>
                                        <small class="text-muted">Kích cỡ: <strong class="text-danger">{{ $item->actual_size }}</strong></small>
                                    </td>
                                    <td class="text-center">x{{ $item->quantity }}</td>
                                    <td class="text-end fw-semibold text-dark">
                                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }}đ
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold fs-5 text-dark">Tổng tiền thanh toán:</span>
                        <span class="fw-bold text-danger fs-3">{{ number_format($totalPrice, 0, ',', '.') }}đ</span>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-bold py-3 shadow-sm fs-5">
                        🚀 XÁC NHẬN ĐẶT HÀNG
                    </button>

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-50 fw-semibold py-2 shadow-sm text-center">
                            🛒 Về Giỏ Hàng
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-dark w-50 fw-semibold py-2 shadow-sm text-center">
                            🏠 Về Trang Chủ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const radCod = document.getElementById('method_cod');
        const radQr = document.getElementById('method_qr');
        const qrArea = document.getElementById('qr_payment_area');

        function toggleQrArea() {
            if (radQr.checked) {
                qrArea.classList.remove('d-none');
            } else {
                qrArea.classList.add('d-none');
            }
        }

        radCod.addEventListener('change', toggleQrArea);
        radQr.addEventListener('change', toggleQrArea);

        // Click vào vùng bọc radio cũng sẽ check
        document.querySelectorAll('.dynamic-payment-option').forEach(div => {
            div.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                toggleQrArea();
            });
        });
    });
</script>
@endsection
