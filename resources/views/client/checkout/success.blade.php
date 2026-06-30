@extends('client.layouts.master')

@section('title', 'Đặt hàng thành công')

@section('content')
<div class="container py-5 text-center" style="min-height: 75vh;">
    <div class="py-5 bg-white rounded shadow-sm border mx-auto px-4" style="max-width: 600px;">
        <div class="mb-4 text-success" style="font-size: 4.5rem;">✓</div>
        <h2 class="fw-bold text-success mb-2">Đặt Hàng Thành Công!</h2>
        <p class="text-muted fs-5">Cảm ơn bạn đã mua sắm tại Shoes Shop.</p>

        <div class="p-3 bg-light rounded my-4 d-inline-block border">
            <span class="text-secondary fw-semibold">Mã số đơn hàng: </span>
            <span class="badge bg-dark fs-6 px-3">#{{ $orderId }}</span>
        </div>

        <p class="text-secondary small px-3">Chúng tôi sẽ xử lý đơn hàng và liên hệ xác nhận với bạn trong thời gian sớm nhất.</p>

        <div class="mt-4">
            <a href="{{ route('home') }}" class="btn btn-success fw-bold px-4 py-2 shadow-sm">
                🏠 Tiếp Tục Mua Sắm
            </a>
        </div>
    </div>
</div>
@endsection

