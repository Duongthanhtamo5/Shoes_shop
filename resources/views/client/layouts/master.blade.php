<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SHOES SHOP - Cửa Hàng Giày Thể Thao')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/client-style.css') }}" rel="stylesheet">
    @yield('styles') {{-- Nơi để các trang con nhúng thêm CSS riêng nếu cần --}}
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand text-success" href="{{ route('home') }}">SHOES_SHOP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Route::is('categories.*') ? 'active' : '' }}"
                           href="#" id="navbarCategory" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Danh mục
                        </a>
                        <ul class="dropdown-menu shadow border-0" aria-labelledby="navbarCategory">
                            @forelse(\DB::table('categories')->get() as $cat)
                                <li>
                                    <a class="dropdown-item" href="{{ route('home', ['category_id' => $cat->id]) }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @empty
                                <li><a class="dropdown-item text-muted small" href="#">Chưa có danh mục</a></li>
                            @endforelse
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Route::is('brands.*') ? 'active' : '' }}"
                           href="#" id="navbarBrand" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Thương hiệu
                        </a>
                        <ul class="dropdown-menu shadow border-0" aria-labelledby="navbarBrand">
                            @forelse(\DB::table('brands')->get() as $brand)
                                <li>
                                    <a class="dropdown-item" href="{{ route('home', ['brand_id' => $brand->id]) }}">
                                        Giày {{ $brand->name }}
                                    </a>
                                </li>
                            @empty
                                <li><a class="dropdown-item text-muted small" href="#">Chưa có thương hiệu</a></li>
                            @endforelse
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#contactModal">Liên hệ</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm position-relative">
                        Giỏ hàng
                        <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </a>

                    @if(Auth::check())
                        <div class="dropdown">
                            <button class="btn btn-success btn-sm dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                Xin chào, {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userMenu">
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item fw-bold text-primary" href="{{ route('admin.dashboard') }}">Vào trang Quản trị</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                
                                <li><a class="dropdown-item" href="{{ route('order.history') }}">Lịch sử đơn hàng</a></li>

                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">Thay đổi thông tin</a></li>

                                <li>
                                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Đăng xuất</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-success">Đăng nhập</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-shrink-0">
        @yield('content')
    </main>

    {{-- Gọi file cửa sổ liên hệ vừa tách riêng vào đây --}}
    @include('client.layouts.contact')

    @if(Auth::check())
        @include('client.layouts.profile.update')
    @endif

    <footer class="bg-dark text-white-50 text-center py-3 border-top border-secondary mt-auto">
        <p class="m-0 small">&copy; 2026 SHOES_SHOP - Toàn quyền quản lý hệ thống bán giày thể thao.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @if(session('success') || $errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let msg = "{{ session('success') ?: $errors->first() }}";
                alert(msg);
            });
        </script>
    @endif

    @stack('scripts') {{-- Nơi để các trang con đẩy script AJAX hoặc hành vi riêng vào --}}
</body>
</html>
