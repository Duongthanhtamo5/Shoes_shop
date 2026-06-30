<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // 1. Xem danh sách giỏ hàng (🛠️ ĐÃ SỬA: Lấy giá từ bảng product_size)
    // 1. Xem danh sách giỏ hàng (🛠️ ĐÃ SỬA: Đổi products.product_image thành products.img)
    public function index()
    {
        $sessionId = Session::getId();
        $userId = Auth::id();

        // Lấy danh sách sản phẩm trong giỏ kèm thông tin chi tiết (Liên kết thêm bảng product_size)
        $cartItems = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->join('sizes', 'carts.size_id', '=', 'sizes.id')
            ->join('product_size', function($join) {
                $join->on('carts.product_id', '=', 'product_size.product_id')
                     ->on('carts.size_id', '=', 'product_size.size_id');
            })
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('carts.user_id', $userId);
                } else {
                    $query->where('carts.session_id', $sessionId);
                }
            })
            ->select(
                'carts.*',
                'products.name as product_name',
                'products.img as product_image', // 🔥 ĐÃ SỬA: Đổi về 'products.img' giống DB của bạn để đặt biệt danh là product_image
                'product_size.price as product_price',
                'sizes.size_number'
            )
            ->get();

        // Tính tổng tiền dựa vào giá thực tế của từng Size trong giỏ hàng
        $totalPrice = $cartItems->sum(function($item) {
            return $item->product_price * $item->quantity;
        });

        $cartCount = $cartItems->sum('quantity');

        return view('client.cart.index', compact('cartItems', 'totalPrice', 'cartCount'));
    }

    // 2. Hàm xử lý thêm sản phẩm ngầm qua AJAX (🛠️ ĐÃ SỬA: Lấy giá theo Size)
    public function add(Request $request)
    {
        $productId = (int)$request->input('product_id');
        $sizeId = (int)$request->input('size_id');
        $quantity = (int)$request->input('quantity', 1);

        if (!$sizeId) {
            return response()->json(['status' => 'error', 'message' => '📐 Vui lòng chọn kích cỡ (Size giày) trước khi thêm vào giỏ!']);
        }

        // 🔥 THÊM: Truy vấn trực tiếp vào bảng product_size để bốc đúng giá của size đó
        $sizeData = DB::table('product_size')
            ->where('product_id', $productId)
            ->where('size_id', $sizeId)
            ->first();

        if (!$sizeData) {
            return response()->json(['status' => 'error', 'message' => '⚠️ Sản phẩm hoặc kích cỡ chọn không hợp lệ hoặc đã hết hàng!']);
        }

        // Đóng gói giá chuẩn của riêng size này
        $currentPrice = $sizeData->price;

        $sessionId = Session::getId();
        $userId = Auth::id();

        // Tìm xem sản phẩm cùng size này đã có trong giỏ chưa
        $cartItem = DB::table('carts')
            ->where('product_id', $productId)
            ->where('size_id', $sizeId)
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->first();

        try {
            if ($cartItem) {
                // Nếu đã có: Cộng dồn số lượng và cập nhật giá mới nhất của size
                DB::table('carts')->where('id', $cartItem->id)->update([
                    'quantity' => $cartItem->quantity + $quantity,
                    'price' => $currentPrice,
                    'updated_at' => now()
                ]);
            } else {
                // Nếu chưa có: Tạo mới dòng dữ liệu kèm giá đúng của size
                DB::table('carts')->insert([
                    'user_id' => $userId,
                    'session_id' => $sessionId,
                    'product_id' => $productId,
                    'size_id' => $sizeId,
                    'quantity' => $quantity,
                    'price' => $currentPrice,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi DB: ' . $e->getMessage()]);
        }

        $totalCartCount = DB::table('carts')
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })->sum('quantity');

        return response()->json([
            'status' => 'success',
            'message' => '🛒 Đã thêm sản phẩm vào giỏ hàng thành công!',
            'cart_count' => $totalCartCount
        ]);
    }

    // 3. Cập nhật tăng giảm số lượng (🛠️ ĐÃ SỬA: Tính lại tổng tiền dựa trên bảng product_size)
    public function updateQuantity(Request $request)
    {
        $cartId = (int)$request->input('cart_id');
        $action = $request->input('action');

        $cartItem = DB::table('carts')->where('id', $cartId)->first();
        if (!$cartItem) {
            return response()->json(['status' => 'error', 'message' => 'Giỏ hàng không tồn tại!']);
        }

        $newQuantity = $cartItem->quantity;
        if ($action === 'increase') {
            $newQuantity += 1;
        } elseif ($action === 'decrease') {
            $newQuantity -= 1;
        }

        if ($newQuantity <= 0) {
            DB::table('carts')->where('id', $cartId)->delete();
            $deleted = true;
        } else {
            DB::table('carts')->where('id', $cartId)->update([
                'quantity' => $newQuantity,
                'updated_at' => now()
            ]);
            $deleted = false;
        }

        $sessionId = Session::getId();
        $userId = Auth::id();

        // 🔥 THÊM: Tính lại tiền giỏ dựa theo giá của bảng product_size đã phân loại
        $cartItems = DB::table('carts')
            ->join('product_size', function($join) {
                $join->on('carts.product_id', '=', 'product_size.product_id')
                     ->on('carts.size_id', '=', 'product_size.size_id');
            })
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('carts.user_id', $userId);
                } else {
                    $query->where('carts.session_id', $sessionId);
                }
            })
            ->select('carts.quantity', 'product_size.price as product_price')
            ->get();

        $totalPrice = $cartItems->sum(function($item) {
            return $item->product_price * $item->quantity;
        });

        return response()->json([
            'status' => 'success',
            'deleted' => $deleted,
            'new_quantity' => $newQuantity,
            'total_price' => number_format($totalPrice, 0, ',', '.') . 'đ'
        ]);
    }
}
