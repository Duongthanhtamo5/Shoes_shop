@extends('client.layouts.master')

@section('title', 'SHOES SHOP - Cửa Hàng Giày Thể Thao')

@section('content')
    <div class="bg-dark text-white text-center mb-5 d-flex align-items-center"
         style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1542291026-7eec264c27ff') no-repeat center/cover; min-height: 60vh; py-5;">
        <div class="container py-5">
            <h1 class="display-3 fw-bold text-uppercase tracking-wider mb-3 animate__animated animate__fadeInDown">BƯỚC ĐI PHONG CÁCH & ĐẲNG CẤP</h1>
            <p class="lead fs-4 mb-4 opacity-90">Khám phá bộ sưu tập những mẫu giày thể thao hot nhất thị trường hiện nay</p>
            <a href="#shop-now" class="btn btn-success btn-lg px-5 py-3 fw-bold text-uppercase shadow-lg rounded-pill">Mua ngay bây giờ</a>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <form action="{{ route('home') }}" method="GET">
                    @if(request()->has('category_id'))
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    @endif
                    @if(request()->has('brand_id'))
                        <input type="hidden" name="brand_id" value="{{ request('brand_id') }}">
                    @endif

                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 ps-4 text-muted">🔍</span>
                        <input type="text" name="search" class="form-control border-0 fs-6 py-3"
                               placeholder="Nhập tên giày, hãng giày (Nike...) hoặc loại giày cần tìm..."
                               value="{{ $search ?? '' }}">
                        @if(!empty($search) || request()->has('category_id') || request()->has('brand_id'))
                            <a href="{{ route('home') }}" class="btn bg-white border-0 text-muted d-flex align-items-center pe-3">❌</a>
                        @endif
                        <button type="submit" class="btn btn-success px-4 fw-bold text-uppercase fs-6">Tìm kiếm</button>
                    </div>
                </form>
                @if(!empty($search))
                    <div class="text-center mt-3 text-muted small">
                        Tìm thấy <span class="fw-bold text-success">{{ $products->count() }}</span> kết quả cho từ khóa "<span class="italic">{{ $search }}</span>"
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="container-fluid px-md-5 mb-5" id="shop-now">
        <div class="row g-4 justify-content-center">

            <div class="col-xl-2 col-lg-3 col-12 ms-xl-4">
                <div class="bg-white p-3 rounded shadow-sm border sticky-top" style="top: 90px; z-index: 10;">
                    <h5 class="fw-bold text-dark pb-2 mb-3 border-bottom text-uppercase fs-6">🔥 Bán Chạy Nhất</h5>

                    <div class="d-flex flex-column gap-3" style="max-height: 520px; overflow-y: auto; scrollbar-width: none; -ms-overflow-style: none;">
                        <style>
                            div::-webkit-scrollbar { display: none; }
                        </style>

                        @foreach($products->take(10) as $hotProduct)
                            <div class="d-flex align-items-center gap-2 border-bottom pb-2">
                                <a href="{{ route('products.detail', $hotProduct->id) }}" style="width: 55px; height: 55px; flex-shrink: 0; display: block;">
                                    <img src="{{ !empty($hotProduct->img) ? $hotProduct->img : 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100' }}"
                                         class="w-100 h-100 rounded border"
                                         style="object-fit: cover;"
                                         alt="{{ $hotProduct->name }}"
                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100';">
                                </a>
                                <div class="overflow-hidden">
                                    <h6 class="fw-bold text-dark small text-truncate mb-1" style="font-size: 13px;">
                                        <a href="{{ route('products.detail', $hotProduct->id) }}" class="text-decoration-none text-dark hover-success">
                                            {{ $hotProduct->name }}
                                        </a>
                                    </h6>
                                    <div class="text-danger fw-bold small" style="font-size: 12px;">
                                        {{ number_format($hotProduct->min_price, 0, ',', '.') }}đ
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <div class="col-xl-9 col-lg-8 col-12 me-xl-4">
                @if(session('message'))
                    <div class="alert alert-warning border-0 shadow-sm text-center mb-4">
                        {{ session('message') }}
                    </div>
                @endif

                <h3 class="fw-bold text-dark mb-4 text-uppercase tracking-wide fs-4">
                    @if(request()->has('category_id') && $products->isNotEmpty())
                        Danh mục: {{ $products->first()->category_name }}
                    @elseif(request()->has('brand_id') && $products->isNotEmpty())
                        Thương hiệu: {{ $products->first()->brand_name }}
                    @elseif(!empty($search))
                        Kết quả tìm kiếm cho: "{{ $search }}"
                    @else
                        Bộ sưu tập giày mới nhất
                    @endif
                </h3>

                <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-4">
                    @forelse($products as $product)
                        <div class="col">
                            <div class="card h-100 shadow-sm product-card border-0" style="transition: transform 0.2s ease; overflow: hidden;">
                                <a href="{{ route('products.detail', $product->id) }}" class="d-block w-100" style="height: 220px; overflow: hidden; background-color: #f8f9fa;">
                                    <img src="{{ !empty($product->img) ? $product->img : '...' }}"
                                    class="w-100 h-100 product-img"
                                    style="object-fit: contain; transition: transform 0.3s ease;"
                                    alt="{{ $product->name }}">
                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500';">
                                </a>

                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div>
                                        <span class="text-muted small d-block mb-1 text-uppercase fw-semibold" style="font-size: 11px;">{{ $product->brand_name ?? 'Shoes Shop' }}</span>
                                        <h6 class="card-title fw-bold text-dark text-truncate mb-1" style="font-size: 14px;">
                                            <a href="{{ route('products.detail', $product->id) }}" class="text-decoration-none text-dark hover-success">
                                                {{ $product->name }}
                                            </a>
                                        </h6>
                                        <p class="text-muted small mb-2" style="font-size: 12px;">Mã sản phẩm: #{{ $product->id }}</p>
                                    </div>

                                    <div class="mt-2">
                                        <div class="fw-bold text-danger fs-6 mb-2" style="font-size: 14px;">
                                            @if(isset($product->min_price) && $product->min_price > 0)
                                                @if($product->min_price == $product->max_price)
                                                    {{ number_format($product->min_price, 0, ',', '.') }}đ
                                                @else
                                                    {{ number_format($product->min_price, 0, ',', '.') }}đ - {{ number_format($product->max_price, 0, ',', '.') }}đ
                                                @endif
                                            @else
                                                Liên hệ
                                            @endif
                                        </div>

                                        <a href="{{ route('products.detail', $product->id) }}" class="btn btn-sm btn-dark w-100 fw-semibold py-2" style="font-size: 13px;">
                                            Xem chi tiết
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            @if(request()->has('category_id') || request()->has('brand_id'))
                                Hiện tại danh mục hoặc thương hiệu này chưa có sản phẩm nào phù hợp. Vui lòng quay lại sau!
                            @else
                                Không tìm thấy mẫu giày nào phù hợp với từ khóa của bạn. Vui lòng thử lại từ khác nhé!
                            @endif
                            <div class="mt-3">
                                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-dark fw-semibold">Xem tất cả sản phẩm</a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection
