<!-- THƯ MỤC RIÊNG: resources/views/client/layouts/profile/update.blade.php -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header bg-dark text-white text-center d-block position-relative" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
                <h5 class="modal-title fw-bold m-0" id="profileModalLabel">CẬP NHẬT THÔNG TIN TÀI KHOẢN</h5>
                <button type="button" class="btn-close btn-close-white position-absolute top-50 end-0 translate-middle-y me-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body p-4 text-dark">
                    <!-- 1. Thay đổi số điện thoại -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ Auth::check() ? (Auth::user()->phone ?? '') : '' }}"
                               placeholder="Nhập số điện thoại mới" required>
                    </div>

                    <!-- 2. Thay đổi Email -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Địa chỉ Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ Auth::check() ? Auth::user()->email : '' }}"
                               placeholder="Nhập địa chỉ email mới" required>
                    </div>

                    <hr class="text-muted my-4">
                    <p class="text-muted small fw-bold mb-3 text-uppercase">Nếu muốn thay đổi mật khẩu:</p>

                    <!-- 3. Mật khẩu hiện tại -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control"
                               placeholder="Nhập mật khẩu hiện tại để xác nhận">
                    </div>

                    <!-- 4. Mật khẩu mới -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Mật khẩu mới</label>
                        <input type="password" name="new_password" class="form-control"
                               placeholder="Nhập mật khẩu mới (tối thiểu 6 ký tự)">
                    </div>

                    <!-- 5. Xác nhận mật khẩu mới -->
                    <div class="mb-0">
                        <label class="form-label fw-semibold text-secondary small">Xác nhận mật khẩu mới</label>
                        <input type="password" name="new_password_confirmation" class="form-control"
                               placeholder="Nhập lại mật khẩu mới">
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0 gap-2">
                    <button type="button" class="btn btn-light btn-sm px-3 rounded-pill fw-bold border" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill fw-bold">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>
