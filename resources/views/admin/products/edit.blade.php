@extends('admin.layouts.main')

@section ('content')
    <h2 style="text-align: center;" class="mb-4">Cập nhật sản phẩm</h2>

    @if ($errors->any())
        <div class="alert alert-danger" style="color: red; background: #f8d7da; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-primary">Ảnh sản phẩm hiện tại (Đang lưu trên Cloud)</label>
            <div class="mb-2">
                <img id="currentImage" src="{{ $product->img ?? $product->image }}" alt="Ảnh cũ" style="max-width: 150px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>

            <label class="form-label">Chọn ảnh mới (Nếu muốn thay đổi ảnh cũ)</label>
            <input type="file" name="image" id="editImageInput" class="form-control" accept="image/*">
            <small class="text-muted d-block mt-1">* Bỏ trống ô này nếu bạn muốn giữ nguyên ảnh hiện tại.</small>
        </div>

        

        <div class="mb-3">
            <label class="form-label fw-bold text-dark">Chi tiết sản phẩm</label>
            <textarea name="description" class="form-control" rows="5" placeholder="Nhập mô tả chi tiết sản phẩm...">{{ $product->detail ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Trạng thái sản phẩm</label>
            <select name="status" class="form-control" required>
                <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Đang bán</option>
                <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Dừng bán</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Danh mục</label>
            <select name="category" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ ($product->category_id ?? $product->category) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand" class="form-control" required>
                <option value="">-- Chọn thương hiệu --</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
        <a href="{{route('admin.products.index')}}" class="btn btn-secondary">Hủy bỏ</a>
    </form>

    <script>
        document.getElementById('editImageInput').addEventListener('change', function(e) {
            let reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('currentImage').src = event.target.result;
            }
            if (e.target.files[0]) {
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
@endsection
