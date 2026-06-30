<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use App\Services\Admin\ProductService;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Danh sách sản phẩm
     */
    public function index(Request $request)
    {
        $query = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('product_size', 'products.id', '=', 'product_size.product_id')
            ->select(
                'products.*',
                'brands.name as brand_name',
                DB::raw('IFNULL(SUM(product_size.inventory), 0) as total_inventory')
            )
            ->groupBy('products.id');

        if ($request->has('search') && $request->search != '') {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword) {
                $q->where('products.id', '=', $keyword)
                  ->orWhere('products.name', 'like', '%' . $keyword . '%');
            });
        }

        $products = $query->orderBy('products.id', 'desc')->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Giao diện thêm sản phẩm mới
     */
    public function create()
    {
        $brands = DB::table('brands')->get();
        $categories = DB::table('categories')->get();
        $sizes = DB::table('sizes')->get();

        return view('admin.products.create', compact('brands', 'categories', 'sizes'));
    }

    /**
     * Xử lý thêm sản phẩm mới và đẩy hình lên Cloudinary
     */
    public function store(Request $request) {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            // ĐÃ SỬA: Thay 'image' thành 'file' để tránh lỗi nhận diện của PHP
            'image'       => 'required|file|mimes:jpeg,png,jpg,gif,webp,avif|max:5120',
        ]);

        // Gán cấu trúc mảng tương thích hoàn toàn với hàm storeProduct trong Service
        $data = [
            'name'        => $request->input('name'),
            'price'       => $request->input('price'),
            'status'      => 'active', // Mặc định kích hoạt khi tạo mới
            'detail'      => $request->input('description'), // Chuyển đổi sang 'detail' cho khớp DB
            'category_id' => $request->input('category'),
            'brand_id'    => $request->input('brand'),
            'sizes'       => $request->input('sizes'),
        ];

        if ($request->hasFile('image')) {
            Configuration::instance(env('CLOUDINARY_URL'));
            $upload = new UploadApi();
            $response = $upload->upload($request->file('image')->getRealPath(), [
                'folder' => 'shoes_shop/products'
            ]);
            $data['img'] = $response['secure_url']; // Sử dụng key 'img' đồng bộ
        }

        // Gọi trực tiếp hàm store của tầng nghiệp vụ xử lý DB bằng Query Builder thay vì gọi Eloquent Model trống
        $this->productService->storeProduct($data);

        return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm mới thành công!');
    }

    /**
     * Giao diện chỉnh sửa sản phẩm (Đổ dữ liệu cũ vào Form)
     */
    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', 'Sản phẩm không tồn tại!');
        }

        $brands = DB::table('brands')->get();
        $categories = DB::table('categories')->get();

        return view('admin.products.edit', compact('product', 'brands', 'categories'));
    }

    /**
     * Xử lý cập nhật thông tin sản phẩm và thay đổi ảnh trên Cloudinary nếu có
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            // ĐH ĐÃ SỬA: Xóa dòng check validate bắt buộc của price ở đây
            'status'      => 'required|string',
            'category'    => 'required',
            'brand'       => 'required',
            'description' => 'nullable|string',
            'image'       => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,avif|max:5120',
        ]);

        // ĐH ĐÃ SỬA: Loại bỏ trường 'price' khỏi mảng dữ liệu gửi sang Service
        $data = [
            'name'        => $request->input('name'),
            'status'      => $request->input('status'),
            'detail'      => $request->input('description'),
            'category_id' => $request->input('category'),
            'brand_id'    => $request->input('brand'),
        ];

        if ($request->hasFile('image')) {
            Configuration::instance(env('CLOUDINARY_URL'));
            $upload = new UploadApi();
            $response = $upload->upload($request->file('image')->getRealPath(), [
                'folder' => 'shoes_shop/products'
            ]);
            $data['img'] = $response['secure_url'];
        }

        $this->productService->updateProduct($id, $data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    /**
     * Xử lý xóa sản phẩm
     */
    public function destroy($id)
    {
        $this->productService->deleteProduct($id);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }
}
