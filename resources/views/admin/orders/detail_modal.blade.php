<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">📄 Chi Tiết Đơn Hàng <span id="modal-order-id"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-secondary text-uppercase border-bottom pb-2">👤 Thông tin khách hàng</h6>
                        <p class="mb-1"><strong>Họ tên:</strong> <span id="modal-cust-name"></span></p>
                        <p class="mb-1"><strong>Số điện thoại:</strong> <span id="modal-cust-phone"></span></p>
                        <p class="mb-1"><strong>Địa chỉ giao hàng:</strong> <span id="modal-cust-address"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-secondary text-uppercase border-bottom pb-2">📋 Thông tin đơn hàng</h6>
                        <p class="mb-1"><strong>Thời gian đặt:</strong> <span id="modal-order-date"></span></p>
                        <p class="mb-1"><strong>Ghi chú của khách:</strong> <span id="modal-order-note" class="text-muted italic"></span></p>
                    </div>
                </div>

                <h6 class="fw-bold text-secondary text-uppercase border-bottom pb-2">👟 Danh sách sản phẩm mua</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tên Sản Phẩm</th>
                                <th class="text-center" style="width: 100px;">Size</th>
                                <th class="text-center" style="width: 100px;">Số Lượng</th>
                                <th class="text-end" style="width: 140px;">Đơn Giá</th>
                                <th class="text-end" style="width: 140px;">Thành Tiền</th>
                            </tr>
                        </thead>
                        <tbody id="modal-order-items">
                            </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end fw-bold fs-6">Tổng cộng thành tiền:</td>
                                <td class="text-end fw-bold text-danger fs-6" id="modal-order-total">0đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng cửa sổ</button>
            </div>
        </div>
    </div>
</div>
