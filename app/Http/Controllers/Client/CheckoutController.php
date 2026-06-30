<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller {

    public function index() {
    // JOIN thêm bảng 'sizes' để lấy số size thực tế
    $cartItems = DB::table('carts')
        ->join('products', 'carts.product_id', '=', 'products.id')
        ->join('sizes', 'carts.size_id', '=', 'sizes.id') // JOIN thêm dòng này
        ->where('carts.user_id', Auth::id())
        ->select('carts.*', 'products.name as product_name', 'sizes.size_number as actual_size') // Lấy size_number đặt tên là actual_size
        ->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống!');
    }

    $totalPrice = $cartItems->sum(function($item) {
        return $item->price * $item->quantity;
    });

    return view('client.checkout.index', compact('cartItems', 'totalPrice'));
}

    public function placeOrder(Request $request) {
        // 1. Bổ sung validate trường payment_method để tránh lỗi dữ liệu rỗng
        $request->validate([
            'receiver_name' => 'required|string|max:255',
            'receiver_phone' => 'required|numeric',
            'receiver_address' => 'required|string',
            'payment_method' => 'required|string|in:COD,BANK_TRANSFER', // Bắt buộc phải chọn 1 trong 2 loại
        ], [
            'receiver_name.required' => 'Vui lòng điền họ và tên người nhận.',
            'receiver_phone.required' => 'Vui lòng nhập số điện thoại.',
            'receiver_address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
        ]);

        // 2. Thêm JOIN với cả bảng products và sizes để đồng bộ dữ liệu nếu có lỗi quay đầu
        $cartItems = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->join('sizes', 'carts.size_id', '=', 'sizes.id')
            ->where('carts.user_id', Auth::id())
            ->select('carts.*', 'products.name as product_name', 'sizes.size_number as actual_size')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Giỏ hàng trống.');
        }

        $totalPrice = $cartItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        DB::beginTransaction();
        try {
            // Tạo hóa đơn mới
            $order = Order::create([
                'user_id'        => Auth::id(),
                'name_guest'     => $request->receiver_name,
                'phone_number'   => $request->receiver_phone,
                'address'        => $request->receiver_address,
                'total_amount'   => $totalPrice,
                'payment_method' => $request->payment_method,
                'status'         => 'pending',
                'note'           => $request->note
            ]);

            // Thêm vào chi tiết hóa đơn (bảng order_items)
            foreach ($cartItems as $item) {
                OrderDetail::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'size_id'    => $item->size_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                ]);
            }

            // Xóa sạch giỏ hàng sau khi đặt thành công
            DB::table('carts')->where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('checkout.success')->with('order_id', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Thanh toán thất bại! Lỗi: ' . $e->getMessage());
        }
    }

    public function success() {
        if (!session()->has('order_id')) {
            return redirect()->route('home');
        }
        $orderId = session('order_id');
        return view('client.checkout.success', compact('orderId'));
    }

    // 4. Trang hiển thị danh sách lịch sử mua hàng của khách
public function history() {
    // 1. Lấy toàn bộ danh sách đơn hàng của user hiện tại
    $orders = DB::table('order')
        ->where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    // 2. Tính tổng tiền các đơn ĐÃ THANH TOÁN (Trạng thái completed hoặc thành công)
    // Bạn lưu ý check lại chữ trạng thái thành công trong DB của bạn là 'completed' hay 'success' nha
    $totalPaid = $orders->where('status', 'completed')->sum('total_amount');

    // 3. Tính tổng tiền các đơn CHỜ THANH TOÁN (Trạng thái pending hoặc các trạng thái đang xử lý)
    $totalPending = $orders->whereIn('status', ['pending', 'processing'])->sum('total_amount');

    // 4. Truyền thêm 2 biến tổng tiền này sang giao diện
    return view('client.order.history', compact('orders', 'totalPaid', 'totalPending'));
}

// 5. Trang xem chi tiết một đơn hàng cụ thể đã mua
public function historyDetail($id) {
    // Kiểm tra đơn hàng có tồn tại và có đúng là của người đang đăng nhập không
    $order = DB::table('order')
        ->where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    if (!$order) {
        return redirect()->route('order.history')->with('error', 'Không tìm thấy hóa đơn này!');
    }

    // Lấy danh sách sản phẩm thuộc đơn hàng này (JOIN với bảng products để hiển thị tên sản phẩm)
    $orderItems = DB::table('order_items')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('sizes', 'order_items.size_id', '=', 'sizes.id')
        ->where('order_items.order_id', $id)
        ->select('order_items.*', 'products.name as product_name', 'sizes.size_number')
        ->get();

    return view('client.order.detail', compact('order', 'orderItems'));
}
}
