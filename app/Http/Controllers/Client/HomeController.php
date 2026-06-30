<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    // 1. Hiển thị trang chủ bán giày cho Customer (Đã tích hợp lọc thông minh và khoảng giá theo size)
    // 1. Hiển thị trang chủ bán giày cho Customer (ĐÃ SỬA: Đồng bộ đếm số lượng giỏ hàng)
    // Hiển thị trang chủ bán giày cho Customer (ĐÃ SỬA: Bảo đảm bốc đúng cột img)
    public function index(Request $request)
    {
        // Tạo truy vấn gốc liên kết với các bảng liên quan
        $query = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('product_size', 'products.id', '=', 'product_size.product_id')
            ->select(
                'products.*',
                'products.img as img', // 🔥 ĐẢM BẢO: Bốc đúng cột img trong DB của bạn ra ngoài trang chủ
                'categories.name as category_name',
                'brands.name as brand_name',
                DB::raw('MIN(product_size.price) as min_price'),
                DB::raw('MAX(product_size.price) as max_price')
            );

        // Tiếp nhận bộ lọc tìm kiếm và phân loại
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $brandId = $request->input('brand_id');

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'LIKE', '%' . $search . '%')
                  ->orWhere('categories.name', 'LIKE', '%' . $search . '%')
                  ->orWhere('brands.name', 'LIKE', '%' . $search . '%');
            });
        }

        if (!empty($categoryId)) {
            $query->where('products.category_id', $categoryId);
        }

        if (!empty($brandId)) {
            $query->where('products.brand_id', $brandId);
        }

        $products = $query->groupBy('products.id', 'categories.name', 'brands.name')
                          ->orderBy('products.id', 'desc')
                          ->get();

        // Tính tổng số lượng giỏ hàng cho badge
        $sessionId = Session::getId();
        $userId = Auth::id();

        $cartCount = DB::table('carts')
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->sum('quantity');

        return view('client.home', compact('products', 'search', 'cartCount'));
    }

    // 2. Hiển thị trang chi tiết sản phẩm (Đã đồng bộ giá ảo ban đầu và giá thực tế từng size)
    public function detail($id)
    {
        // Lấy thông tin chi tiết sản phẩm và tên thương hiệu tương ứng
        $product = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            // 🔥 THÊM: Liên kết lấy giá nhỏ nhất làm giá hiển thị mặc định ban đầu khi chưa chọn size
            ->leftJoin('product_size', 'products.id', '=', 'product_size.product_id')
            ->where('products.id', $id)
            ->select(
                'products.*',
                'brands.name as brand_name',
                DB::raw('MIN(product_size.price) as price') // 🔥 SỬA LỖI: Tạo thuộc tính ->price tạm thời tránh sập giao diện
            )
            ->groupBy('products.id', 'brands.name')
            ->first();

        // Nếu không tìm thấy sản phẩm, đá về trang chủ kèm thông báo lỗi
        if (!$product) {
            return redirect()->route('home')->with('message', '⚠️ Sản phẩm không tồn tại hoặc đã bị xóa!');
        }

        // Lấy danh sách các Size số, tồn kho và mức giá tương ứng của riêng sản phẩm này
        $sizes = DB::table('product_size')
            ->join('sizes', 'product_size.size_id', '=', 'sizes.id')
            ->where('product_size.product_id', $id)
            // 🔥 SỬA LỖI: Chọn thêm cột 'product_size.price' để truyền ra data-price cho JavaScript xử lý nhảy tiền
            ->select('sizes.id as size_id', 'sizes.size_number', 'product_size.inventory', 'product_size.price')
            ->orderBy('sizes.size_number', 'asc')
            ->get();

        // Giữ nguyên bộ đếm số lượng giỏ hàng thông minh theo Session/User của bạn
        $sessionId = Session::getId();
        $userId = Auth::id();

        $cartCount = DB::table('carts')
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->sum('quantity');

        return view('client.products.detail', compact('product', 'sizes', 'cartCount'));
    }
}
