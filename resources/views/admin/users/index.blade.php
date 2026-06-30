@extends('admin.layouts.main')

@section('content')
<div class="container-fluid">

    <div class="mb-5">
        <div class="d-flex align-items-center mb-3">
            <h4 class="fw-bold m-0 text-warning">⭐ ĐỀ XUẤT: KHÁCH HÀNG TIỀM NĂNG (VIP)</h4>
            <span class="ms-2 badge bg-warning text-dark fw-bold">Top chi tiêu</span>
        </div>

        <div class="card border-0 shadow-sm rounded-3" style="border-top: 4px solid #ffc107 !important;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-2" style="width: 100px;">Hạng</th>
                                <th>Tên khách hàng</th>
                                <th>Số điện thoại</th>
                                <th class="text-center">Đơn đã mua</th>
                                <th class="text-center">Sản phẩm đã lấy</th>
                                <th class="text-end pe-4">Tổng doanh thu chi trả</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vipCustomers as $index => $vip)
                                <tr>
                                    <td class="ps-4">
                                        @if($index == 0)
                                            <span class="badge bg-danger rounded-pill">🥇 Top 1</span>
                                        @elseif($index == 1)
                                            <span class="badge bg-primary rounded-pill">🥈 Top 2</span>
                                        @elseif($index == 2)
                                            <span class="badge bg-info rounded-pill">🥉 Top 3</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill">#{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-dark">{{ $vip->name }}</td>
                                    <td class="text-muted font-monospace">{{ $vip->phone ?? '---' }}</td>
                                    <td class="text-center fw-semibold text-dark">{{ $vip->total_orders }} đơn</td>
                                    <td class="text-center fw-semibold text-muted">{{ $vip->total_products }} SP</td>
                                    <td class="text-end fw-bold text-success pe-4">
                                        {{ number_format($vip->total_spent, 0, ',', '.') }}đ
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        ℹ️ Hệ thống chưa có đủ dữ liệu đơn hàng thành công để lọc danh sách đề xuất.
                                    </td>
                                </tr> @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div class="d-flex align-items-center">
                <h4 class="fw-bold m-0 text-dark">👥 TẤT CẢ KHÁCH HÀNG</h4>
                <span class="ms-2 badge bg-dark px-3 py-2">Tổng số: {{ $allCustomers->count() }} tài khoản</span>
            </div>

            <form action="{{ route('admin.users.index') }}" method="GET" style="max-width: 450px;" class="w-100">
                <div class="input-group input-group-sm shadow-sm">
                    <input type="text" name="keyword" class="form-control"
                           placeholder="Nhập tên, email hoặc số điện thoại..."
                           value="{{ $keyword ?? '' }}">
                    <button class="btn btn-success fw-semibold" type="submit">🔍 Tìm kiếm</button>
                    @if(!empty($keyword))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">❌ Xóa</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-4 py-3" style="width: 80px;">ID</th>
                                <th>Tên khách hàng</th>
                                <th>Số điện thoại</th>
                                <th class="text-center">Số đơn đặt</th>
                                <th class="text-center">Số SP đã mua</th>
                                <th class="text-end">Tổng tiền đã chi</th>
                                <th class="text-center pe-4">Ngày đăng ký</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allCustomers as $customer)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">#{{ $customer->id }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $customer->name }}</div>
                                        <small class="text-muted">{{ $customer->email }}</small>
                                    </td>
                                    <td class="font-monospace fw-semibold text-secondary">
                                        {{ $customer->phone ?? 'Chưa cập nhật' }}
                                    </td>
                                    <td class="text-center fw-bold text-primary">
                                        {{ $customer->total_orders }} đơn
                                    </td>
                                    <td class="text-center fw-bold text-info">
                                        {{ number_format($customer->total_products, 0, ',', '.') }} đôi
                                    </td>
                                    <td class="text-end fw-bold text-danger">
                                        {{ number_format($customer->total_spent, 0, ',', '.') }}đ
                                    </td>
                                    <td class="text-center text-muted small pe-4">
                                        {{ date('d/m/Y', strtotime($customer->created_at)) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        📭 Không tìm thấy tài khoản khách hàng nào tương thích trên hệ thống.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
