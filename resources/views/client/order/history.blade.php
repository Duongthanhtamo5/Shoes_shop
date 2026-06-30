@extends('client.layouts.master')

@section('title', 'SHOES SHOP - Lịch Sử Đơn Hàng')

@section('content')
<div class="container py-5" style="min-height: 75vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">📜 Lịch Sử Đơn Hàng</h3>
        <a href="{{ route('home') }}" class="btn btn-outline-dark fw-semibold shadow-sm">
            🏠 Quay lại Trang Chủ
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="text-center py-5 bg-white rounded shadow-sm border">
            <p class="text-muted m-0">Bạn chưa mua đơn hàng nào tại Shoes Shop.</p>
            <a href="{{ route('home') }}" class="btn btn-dark btn-sm mt-3 fw-bold">Mua sắm ngay</a>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-success bg-opacity-10 rounded border border-success border-opacity-25 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-success small fw-bold uppercase d-block">Tổng tiền đã thanh toán</span>
                        <h4 class="fw-bold text-success m-0 mt-1">{{ number_format($totalPaid, 0, ',', '.') }}đ</h4>
                    </div>
                    <span class="fs-1"></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-danger bg-opacity-10 rounded border border-danger border-opacity-25 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-danger small fw-bold uppercase d-block">Tổng tiền chờ thanh toán / xử lý</span>
                        <h4 class="fw-bold text-danger m-0 mt-1">{{ number_format($totalPending, 0, ',', '.') }}đ</h4>
                    </div>
                    <span class="fs-1"></span>
                </div>
            </div>
        </div>

        <div class="table-responsive bg-white p-3 rounded shadow-sm border">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Người nhận</th>
                        <th>Tổng tiền</th>
                        <th>Hình thức</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="fw-bold text-primary">#{{ $order->id }}</td>
                        <td>{{ date('d/m/Y H:i', strtotime($order->created_at)) }}</td>
                        <td>
                            <span class="d-block fw-semibold">{{ $order->name_guest }}</span>
                            <small class="text-muted">{{ $order->phone_number }}</small>
                        </td>
                        <td class="fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                        <td>
                            <span class="badge bg-secondary">{{ $order->payment_method }}</span>
                        </td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Chờ xử lý</span>
                            @elseif($order->status == 'processing')
                                <span class="badge bg-info text-dark">Đang xử lý</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">Thành công</span>
                            @else
                                <span class="badge bg-danger">Đã hủy</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('order.historyDetail', $order->id) }}" class="btn btn-outline-dark btn-sm fw-semibold">
                                🔍 Xem chi tiết
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
