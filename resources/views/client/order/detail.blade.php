@extends('client.layouts.master')

@section('title', 'SHOES SHOP - Chi Tiết Đơn Hàng #' . $order->id)

@section('content')
<div class="container py-5" style="min-height: 75vh;">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('order.history') }}" class="btn btn-outline-dark fw-semibold">
            ⬅️ Quay lại danh sách đơn
        </a>
        <h4 class="fw-bold m-0 text-secondary">Chi tiết đơn hàng #{{ $order->id }}</h4>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="bg-white p-4 rounded shadow-sm border h-100">
                <h5 class="fw-bold mb-3 border-bottom pb-2">📋 Thông tin đơn hàng</h5>
                <p class="mb-2"><strong>Người nhận:</strong> {{ $order->name_guest }}</p>
                <p class="mb-2"><strong>Số điện thoại:</strong> {{ $order->phone_number }}</p>
                <p class="mb-2"><strong>Địa chỉ:</strong> {{ $order->address }}</p>
                <p class="mb-2"><strong>Ngày đặt:</strong> {{ date('d/m/Y H:i', strtotime($order->created_at)) }}</p>
                <p class="mb-2"><strong>Thanh toán:</strong> <span class="badge bg-dark">{{ $order->payment_method }}</span></p>
                <p class="mb-0"><strong>Ghi chú:</strong> <span class="text-muted">{{ $order->note ?? 'Không có' }}</span></p>
            </div>
        </div>

        <div class="col-md-8">
            <div class="bg-white p-4 rounded shadow-sm border h-100">
                <h5 class="fw-bold mb-3 border-bottom pb-2">👟 Danh sách sản phẩm</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Kích cỡ</th>
                                <th class="text-center">Giá bán</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderItems as $item)
                            <tr>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $item->product_name }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $item->size_number }}</span>
                                </td>
                                <td class="text-center">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                <td class="text-center">x{{ $item->quantity }}</td>
                                <td class="text-end fw-bold text-dark">
                                    {{ number_format($item->price * $item->quantity, 0, ',', '.') }}đ
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <hr>
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <span class="fs-5 text-muted me-3">Tổng số tiền đã thanh toán:</span>
                    <span class="fw-bold text-danger fs-3">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
