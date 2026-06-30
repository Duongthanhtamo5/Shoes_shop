@extends('admin.layouts.main')

@section('content')

{{-- Hiển thị thông báo thành công hoặc lỗi từ hệ thống --}}
@if (session('success'))
    <div class="alert alert-success" style="color: green; background: #d4edda; padding: 6px 12px; margin-bottom: 15px; border-radius: 5px; font-size: 13px;">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger" style="color: red; background: #f8d7da; padding: 6px 12px; margin-bottom: 15px; border-radius: 5px; font-size: 13px;">
        {{ session('error') }}
    </div>
@endif

<div style="max-width: 95%; margin: 0 auto; font-size: 14px;">
    <h1 class="mb-4 fs-4 fw-bold">📂 Quản lý danh mục giày</h1>

    <div class="row g-4">
        {{-- KHỐI BÊN TRÁI: FORM THÊM DANH MỤC MỚI --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 bg-white rounded">
                <h5 class="fw-bold text-dark fs-6 mb-3 pb-2 border-bottom">➕ Thêm danh mục mới</h5>

                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên danh mục</label>
                        <input type="text" name="name" class="form-control form-control-sm" required placeholder="Ví dụ: Giày Chạy Bộ, Giày Sneaker...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Danh mục cha (Nếu có)</label>
                        <select name="parent_id" class="form-control form-control-sm">
                            <option value="">-- Là danh mục gốc --</option>
                            @foreach($categories as $cat)
                                @if(empty($cat->parent_id)) {{-- Chỉ hiển thị danh mục gốc làm cha --}}
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 11px;">Giúp phân cấp (Ví dụ: "Giày Nam" là con của "Giày Thể Thao").</small>
                    </div>

                    <button type="submit" class="btn btn-sm btn-success w-100 fw-bold py-2 mt-2">Lưu danh mục</button>
                </form>
            </div>
        </div>

        {{-- KHỐI BÊN PHẢI: BẢNG DANH SÁCH DANH MỤC HIỆN CÓ --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0 p-3 bg-white rounded">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark fs-6 m-0">📊 Tất cả danh mục</h5>

                    {{-- Ô Tìm kiếm nhanh danh mục --}}
                    <form action="#" method="GET" style="max-width: 250px; width: 100%;">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Tìm tên danh mục..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-dark">Tìm</button>
                        </div>
                    </form>
                </div>

                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 8%;" class="text-center">ID</th>
                            <th>Tên danh mục</th>
                            <th>Đường dẫn (Slug)</th>
                            <th>Cấp bậc</th>
                            <th style="width: 20%;" class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="text-center text-muted">{{ $category->id }}</td>
                                <td class="fw-bold text-dark">{{ $category->name }}</td>
                                <td class="text-secondary font-monospace" style="font-size: 12px;">{{ $category->slug }}</td>
                                <td>
                                    @if(!empty($category->parent_id))
                                        {{-- Tìm danh mục cha tương ứng --}}
                                        @php
                                            $parent = $categories->firstWhere('id', $category->parent_id);
                                        @endphp
                                        <span class="badge bg-light text-dark border">Con của: {{ $parent->name ?? 'N/A' }}</span>
                                    @else
                                        <span class="badge bg-primary">Danh mục gốc</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{-- Nút Cập nhật --}}
                                    <a href="#" class="btn btn-sm btn-warning" style="font-size: 11px; padding: 2px 6px;">Sửa</a>

                                    {{-- Nút Xóa dữ liệu --}}
                                    <form action="#" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" style="font-size: 11px; padding: 2px 6px;" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này không?')">
                                            Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">📭 Chưa có dữ liệu danh mục nào được tạo!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
