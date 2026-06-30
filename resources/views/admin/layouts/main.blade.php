<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; transition: all 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #343a40; color: white; border-left: 4px solid #198754; }
        .sidebar .dropdown-menu { background-color: #343a40; border: none; padding: 0; }
        .sidebar .dropdown-item { border-left: none !important; padding-left: 30px; }
        .sidebar .dropdown-item:hover { background-color: #495057; }
        .navbar-admin { background-color: white; border-bottom: 1px solid #dee2e6; }
        .main-content { padding: 25px; min-height: calc(100vh - 56px); }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 px-0 sidebar shadow">
                <div class="p-3 text-center border-bottom border-secondary">
                    <h5 class="text-success m-0 fw-bold">SHOES_SHOP</h5>
                </div>

               <div class="py-2">
                <small class="text-uppercase text-muted px-3 d-block my-2" style="font-size: 11px; letter-spacing: 0.5px;">Quản lý kho</small>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    📊 Dashboard Thống kê
                </a>

                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">👟 Sản phẩm</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">📦 Quản lý đơn hàng</a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">👥 Danh sách khách hàng</a>
                <a href="{{ route('admin.inventory.import.create') }}" class="{{ request()->routeIs('inventory.import.*') ? 'active' : '' }}">📥 Nhập kho</a>
                <a href="{{ route('admin.inventory.export.create') }}" class="{{ request()->routeIs('admin.inventory.export.*') ? 'active' : '' }}">📤 Xuất kho</a>

                <div class="dropdown">
                    <a href="#" class="dropdown-toggle {{ request()->routeIs('brands.*') || request()->routeIs('sizes.*') || request()->routeIs('categories.*') ? 'active' : '' }}" id="dropdownOther" data-bs-toggle="dropdown" aria-expanded="false">
                        📁 Xem thêm
                    </a>
                    <ul class="dropdown-menu w-100 rounded-0" aria-labelledby="dropdownOther">
                        <li><a href="{{ route('admin.categories.index') }}" class="dropdown-item py-2 {{ request()->routeIs('categories.*') ? 'text-white fw-bold bg-secondary' : 'text-white-50' }}">📂 Danh mục giày</a></li>

                        <li><a href="{{ route('admin.brands.index') }}" class="dropdown-item py-2 {{ request()->routeIs('brands.*') ? 'text-white fw-bold bg-secondary' : 'text-white-50' }}">✨ Thương hiệu</a></li>
                        <li><a href="{{ route('admin.sizes.index') }}" class="dropdown-item py-2 {{ request()->routeIs('sizes.*') ? 'text-white fw-bold bg-secondary' : 'text-white-50' }}">📏 Kích cỡ (Size)</a></li>
                    </ul>
                </div>
                <a href="{{ route('system_logs.index') }}" class="{{ request()->routeIs('inventory.logs') ? 'active' : '' }}">
                    ⌛ Log hệ thống
                </a>
                <a href="{{ route('admin.reports.revenue') }}" class="{{ request()->routeIs('admin.reports.revenue') ? 'active' : '' }}">
                    📋 Báo cáo thống kê
                </a>
            </div>
        </div>

            <div class="col-md-9 col-lg-10 px-0 d-flex flex-column">

                <nav class="navbar navbar-admin px-4 py-2 d-flex justify-content-between align-items-center">
                    <span class="text-secondary fw-semibold">Hệ thống quản trị website</span>

                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle fw-semibold px-3" type="button" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Xin chào, Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="adminDropdown" style="font-size: 13px;">
                            <li><a class="dropdown-item py-2" href="{{ route('admin.admin.change_password') }}">🔐 Đổi mật khẩu</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item text-danger py-2" href="#" onclick="event.preventDefault(); if(confirm('Bạn có chắc chắn muốn đăng xuất không?')) { document.getElementById('logout-form').submit(); }">
                                     Đăng xuất
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </nav>

                <div class="main-content">
                    @yield('content')
                </div>

            </div> </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
