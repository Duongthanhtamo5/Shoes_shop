<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #343a40 0%, #212529 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-register { border: none; border-radius: 15px; max-width: 420px; width: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    </style>
</head>
<body>

<div class="card card-register bg-white p-4 my-4">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-success m-0">SHOES_SHOP</h3>
        <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 1px;">Đăng ký tài khoản thành viên</small>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2" style="font-size: 13px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.handle') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold text-secondary small">Họ và tên của bạn</label>
            <input type="text" name="name" class="form-control" placeholder="Ví dụ: Nguyễn Văn A" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-secondary small">Địa chỉ Email</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-secondary small">Mật khẩu (Tối thiểu 6 ký tự)</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold text-secondary small">Nhập lại mật khẩu để xác nhận</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm mb-3">
            ĐĂNG KÝ NGAY
        </button>

        <div class="text-center">
            <small class="text-muted">Bạn đã có tài khoản rồi? <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Đăng nhập</a></small>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
