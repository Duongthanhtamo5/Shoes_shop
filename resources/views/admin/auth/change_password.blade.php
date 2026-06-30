@extends('admin.layouts.main') {{-- Đảm bảo trỏ đúng tên file layout gốc của bạn --}}

@section('content')
<div class="container-fluid px-3">
    <div class="mb-4">
        <h4 class="fw-bold text-dark m-0">🔐 Đổi Mật Khẩu Tài Khoản</h4>
        <small class="text-muted">Thay đổi mật khẩu định kỳ để nâng cao tính bảo mật cho hệ thống quản trị</small>
    </div>

    @if (session('message'))
        <div class="alert alert-success border-0 shadow-sm mb-3" style="color: green; background-color: #d4edda; max-width: 500px;">
            {{ session('message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2 mb-3" style="font-size: 13px; max-width: 500px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3" style="max-width: 500px;">
        <div class="card-body p-4">
            <form action="{{ url('/admin/change-password') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Mật khẩu hiện tại:</label>
                    <input type="password" name="current_password" class="form-control" placeholder="Nhập mật khẩu đang dùng..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary small">Mật khẩu mới (Tối thiểu 6 ký tự):</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Nhập mật khẩu mới..." required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-secondary small">Xác nhận mật khẩu mới:</label>
                    <input type="password" name="new_password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu mới để kiểm tra..." required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 fw-bold shadow-sm">💾 Cập nhật mật khẩu</button>
                    <a href="{{ url('/admin/dashboard') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
