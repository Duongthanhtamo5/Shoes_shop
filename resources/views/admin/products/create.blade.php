@extends('admin.layouts.main')

@section ('content')
    <h2 style="text-align: center;" class="mb-4">Thêm sản phẩm mới</h2>

    @if ($errors->any())
        <div class="alert alert-danger" style="color: red; background: #f8d7da; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{route('admin.products.store')}}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" required placeholder="Nhập tên giày...">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-success">Ảnh sản phẩm (Tải thẳng lên Cloudinary)</label>
            <input type="file" name="image" id="imageInput" class="form-control" accept="image/*" required>
            <small class="text-muted d-block mt-1">* Hỗ trợ định dạng: jpeg, png, jpg, gif, webp. Dung lượng tối đa: 5MB.</small>

            <div class="mt-2">
                <img id="imagePreview" src="#" alt="Xem trước ảnh" style="max-width: 200px; max-height: 200px; display: none; border: 2px dashed #28a745; padding: 5px; border-radius: 5px;">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Danh mục</label>
            <select name="category" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand" class="form-control" required>
                <option value="">-- Chọn thương hiệu --</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Giá gốc sản phẩm (VNĐ)</label>
            <input type="number" name="price" class="form-control" required placeholder="Ví dụ: 500000">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-dark">Chi tiết sản phẩm</label>
            <textarea name="description" class="form-control" rows="5" placeholder="Nhập mô tả chi tiết sản phẩm, chất liệu, công nghệ, hướng dẫn bảo quản..."></textarea>
            <small class="text-muted">Thông tin này sẽ hiển thị ở trang chi tiết sản phẩm ngoài giao diện khách hàng.</small>
        </div>

        <div class="mb-4 p-3 bg-light rounded border">
            <label class="form-label fw-bold text-dark d-block mb-3">👟 Kích hoạt các Size & Nhập kho:</label>
            <div class="row g-3">
                @foreach($sizes as $size)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="p-2 border rounded bg-white shadow-sm">
                            <div class="form-check mb-2">
                                <input class="form-check-input size-checkbox" type="checkbox"
                                       name="sizes[{{ $size->id }}][active]"
                                       id="size_{{ $size->id }}" value="1"
                                       onchange="toggleSizeInputs({{ $size->id }})">
                                <label class="form-check-label fw-bold text-primary" for="size_{{ $size->id }}">
                                    Size {{ $size->size_number }}
                                </label>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Tồn kho</small>
                                    <input type="number" name="sizes[{{ $size->id }}][inventory]"
                                           id="inv_{{ $size->id }}" class="form-control form-control-sm"
                                           min="0" placeholder="Số lượng" disabled required>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Giá bán (VNĐ)</small>
                                    <input type="number" name="sizes[{{ $size->id }}][price]"
                                           id="price_{{ $size->id }}" class="form-control form-control-sm"
                                           min="0" placeholder="Giá riêng" disabled required>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-success px-4">Lưu sản phẩm</button>
        <a href="{{route('admin.products.index')}}" class="btn btn-secondary">Hủy bỏ</a>
    </form>

    <script>
        function toggleSizeInputs(sizeId) {
            let checkbox = document.getElementById('size_' + sizeId);
            let invInput = document.getElementById('inv_' + sizeId);
            let priceInput = document.getElementById('price_' + sizeId);

            invInput.disabled = !checkbox.checked;
            priceInput.disabled = !checkbox.checked;

            if(checkbox.checked) {
                let mainPrice = document.getElementsByName('price')[0].value;
                if(mainPrice) priceInput.value = mainPrice;
            }
        }

        document.getElementById('imageInput').addEventListener('change', function(e) {
            let reader = new FileReader();
            reader.onload = function(event) {
                let preview = document.getElementById('imagePreview');
                preview.src = event.target.result;
                preview.style.display = 'block';
            }
            if (e.target.files[0]) {
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
@endsection
