<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #343a40 0%, #212529 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-login { border: none; border-radius: 15px; max-width: 400px; width: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    </style>
</head>
<body>

<div class="card card-login bg-white p-4">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-success m-0">SHOES_SHOP</h3>
        <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 1px;">Đăng nhập website</small>
    </div>

    @if (session('message'))
        <div class="alert alert-info py-2 text-center" style="font-size: 13px;">
            {{ session('message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2" style="font-size: 13px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.handle') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold text-secondary small">Địa chỉ Email</label>
            <input type="email" name="email" class="form-control" placeholder="nhap email hoac sdt" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold text-secondary small">Mật khẩu</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm">
            ĐĂNG NHẬP
        </button>
        <div class="text-center mt-3">
            <small class="text-muted">Chưa có tài khoản thành viên?
                <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Đăng ký ngay</a>
            </small>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
