@extends('admin.layouts.main')

@section('content')
<div class="container-fluid px-3">
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark m-0">📦 Quản Lý Đơn Hàng Hệ Thống</h4>
            <small class="text-muted">Xem danh sách, cập nhật trạng thái xử lý và xem chi tiết đơn hàng của khách</small>
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Tìm tên khách, mã đơn..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-dark btn-sm">🔍 Tìm</button>
        </form>
    </div>

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="color: green; background: #d4edda;">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle m-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3" style="width: 80px;">Mã Đơn</th>
                            <th>Khách Hàng</th>
                            <th>Sản Phẩm Đã Mua</th>
                            <th>Số Điện Thoại</th>
                            <th>Tổng Tiền</th>
                            <th>Ngày Đặt</th>
                            <th>Trạng Thái</th>
                            <th class="pe-3 text-center" style="width: 150px;">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="ps-3 fw-bold text-secondary">#{{ $order->id }}</td>
                                <td>
    <a href="javascript:void(0)" class="fw-bold text-primary text-decoration-none view-order-detail" data-id="{{ $order->id }}">
        👤 {{ $order->name_guest }}
    </a>
</td>
<td>
    <small class="text-dark d-block text-truncate" style="max-width: 250px;" title="{{ $order->purchased_products }}">
        📦{{ $order->purchased_products ? $order->purchased_products : 'N/A' }}
    </small>
</td>
<td>{{ $order->phone_number }}</td>
                                <td class="fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                                <td>{{ date('H:i d/m/Y', strtotime($order->created_at)) }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                                    @elseif($order->status == 'processing')
                                        <span class="badge bg-primary">Đang đóng hàng</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge bg-info text-dark">Đang vận chuyển</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success">Hoàn thành</span>
                                    @else
                                        <span class="badge bg-danger">Đã hủy</span>
                                    @endif
                                </td>
                                <td class="pe-3">
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-flex gap-1 justify-content-center">
                                        @csrf
                                       <select name="status" class="form-select form-select-sm" style="font-size: 12px; max-width: 130px;" onchange="this.form.submit()">
                                        <option value="pending"
                                        {{ $order->status == 'pending' ? 'selected' : '' }}
                                        {{ $order->status != 'pending' ? 'disabled' : '' }}>
                                        Chờ xác nhận
                                    </option>

                                    <option value="processing"
                                    {{ $order->status == 'processing' ? 'selected' : '' }}
                                    {{ !in_array($order->status, ['pending', 'processing']) ? 'disabled' : '' }}>
                                    Đang đóng hàng
                                </option>

                                <option value="shipped"
                                {{ $order->status == 'shipped' ? 'selected' : '' }}
                                {{ !in_array($order->status, ['processing', 'shipped']) ? 'disabled' : '' }}>
                                Đang vận chuyển
                            </option>

                            <option value="completed"
                            {{ $order->status == 'completed' ? 'selected' : '' }}
                            {{ !in_array($order->status, ['shipped', 'completed']) ? 'disabled' : '' }}>
                            Hoàn thành
                        </option>

                        <option value="cancelled"
                        {{ $order->status == 'cancelled' ? 'selected' : '' }}
                        {{ $order->status != 'pending' ? 'disabled' : '' }}>
                        Hủy đơn
                     </option>
                    </select>
                </form>
            </td>
        </tr>

        @empty
        <tr>
            <td colspan="7" class="text-center py-5 text-muted">📭 Chưa có đơn hàng nào được ghi nhận.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
</div>
</div>
</div>

@include('admin.orders.detail_modal')

<script>
document.addEventListener("DOMContentLoaded", function () {
    const detailButtons = document.querySelectorAll('.view-order-detail');
    const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));

    detailButtons.forEach(button => {
        button.addEventListener('click', function () {
            const orderId = this.getAttribute('data-id');

            fetch(`/orders/${orderId}/detail`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Đổ dữ liệu chuẩn theo cột database thực tế của bạn
                    document.getElementById('modal-order-id').innerText = '#' + data.order.id;
                    document.getElementById('modal-cust-name').innerText = data.order.name_guest;
                    document.getElementById('modal-cust-phone').innerText = data.order.phone_number;
                    document.getElementById('modal-cust-address').innerText = data.order.address;
                    document.getElementById('modal-order-date').innerText = data.order.created_at;
                    document.getElementById('modal-order-note').innerText = data.order.note ? data.order.note : 'Không có ghi chú';
                    document.getElementById('modal-order-total').innerText = new Intl.NumberFormat('vi-VN').format(data.order.total_amount) + 'đ';

                    let itemsHtml = '';
                    data.items.forEach(item => {
                        let totalItemPrice = item.quantity * item.price;
                        itemsHtml += `
                            <tr>
                                <td class="fw-semibold text-dark">${item.product_name}</td>
                                <td class="text-center"><span class="badge bg-secondary">${item.size_name ? item.size_name : 'N/A'}</span></td>
                                <td class="text-center">${item.quantity}</td>
                                <td class="text-end">${new Intl.NumberFormat('vi-VN').format(item.price)}đ</td>
                                <td class="text-end fw-bold">${new Intl.NumberFormat('vi-VN').format(totalItemPrice)}đ</td>
                            </tr>
                        `;
                    });
                    document.getElementById('modal-order-items').innerHTML = itemsHtml;

                    modal.show();
                })
                .catch(error => console.error('Error:', error));
        });
    });
});
</script>
@endsection
