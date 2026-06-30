<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    // 1. Hiển thị danh sách đơn hàng (Có tích hợp tìm kiếm & lọc trạng thái)
    public function index(Request $request)
    {
        $query = DB::table('order')
        ->leftJoin('order_items', 'order.id', '=', 'order_items.order_id')
        ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
        ->select(
        'order.*',
        // ✨ ĐÃ SỬA: Dùng CONCAT để nối thêm số lượng (x...) vào sau tên mỗi sản phẩm
        DB::raw("GROUP_CONCAT(DISTINCT CONCAT(products.name, ' (x', order_items.quantity, ')') SEPARATOR ', ') as purchased_products")
    )
    ->groupBy('order.id')
    ->orderBy('order.id', 'desc');

        // Lọc theo trạng thái đơn hàng nếu có chọn
        if ($request->filled('status_filter')) {
            $query->where('status', $request->status_filter);
        }

        // Tìm kiếm theo tên khách hoặc mã đơn, số điện thoại
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword) {
                $q->where('name_guest', 'like', '%' . $keyword . '%')
                  ->orWhere('id', $keyword)
                  ->orWhere('phone_number', 'like', '%' . $keyword . '%');
            });
        }

        $orders = $query->get();

        return view('admin.orders.index', compact('orders'));
    }

    // 2. Cập nhật trạng thái đơn hàng & Tự động trừ kho + Ghi lịch sử
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled'
        ]);

        // Lấy thông tin đơn hàng hiện tại
        $currentOrder = DB::table('order')->where('id', $id)->first();

        if (!$currentOrder) {
            return redirect()->back()->with('message', '⚠️ Không tìm thấy đơn hàng!');
        }

        // Nếu đơn hàng đã Hoàn thành hoặc đã Hủy rồi thì khóa không cho sửa
        if (in_array($currentOrder->status, ['completed', 'cancelled'])) {
            return redirect()->back()->with('message', '⚠️ Đơn hàng đã kết thúc, không thể thay đổi trạng thái!');
        }

        // Trọng số quy trình tuyến tính
        $statusPriority = [
            'pending'    => 1,
            'processing' => 2,
            'shipped'    => 3,
            'completed'  => 4,
            'cancelled'  => 99
        ];

        $currentPriority = $statusPriority[$currentOrder->status] ?? 0;
        $newPriority = $statusPriority[$request->status] ?? 0;

        // Chặn quay đầu trạng thái
        if ($request->status != 'cancelled' && $newPriority < $currentPriority) {
            return redirect()->back()->with('message', '⚠️ Không thể quay ngược lại trạng thái trước đó!');
        }

        // Chặn hủy đơn muộn
        if ($request->status == 'cancelled' && $currentOrder->status != 'pending') {
            return redirect()->back()->with('message', '⚠️ Đơn hàng đã được xử lý hoặc vận chuyển, không thể hủy!');
        }

        // 🚀 LOGIC TỰ ĐỘNG TRỪ KHO THEO SIZE GIÀY & GHI LOG KHI XÁC NHẬN ĐƠN
        if ($request->status == 'processing' && $currentOrder->status == 'pending') {

            $orderItems = DB::table('order_items')
                            ->where('order_id', $id)
                            ->get();

            DB::beginTransaction();
            try {
                foreach ($orderItems as $item) {
                    // 1. Kiểm tra số lượng tồn kho thực tế
                    $inventoryCheck = DB::table('product_size')
                        ->where('product_id', $item->product_id)
                        ->where('size_id', $item->size_id)
                        ->first();

                    if (!$inventoryCheck || $inventoryCheck->inventory < $item->quantity) {
                        DB::rollBack();
                        return redirect()->back()->with('message', "⚠️ Thất bại! Sản phẩm ID {$item->product_id} (Size ID: {$item->size_id}) không đủ tồn kho để xuất!");
                    }

                    // 2. Thực hiện trừ kho chuẩn vào cột 'inventory'
                    DB::table('product_size')
                        ->where('product_id', $item->product_id)
                        ->where('size_id', $item->size_id)
                        ->decrement('inventory', $item->quantity);

                    // 3. Ghi nhận lịch sử xuất kho tự động đồng bộ 100% theo các cột Data có sẵn
                    DB::table('inventory_logs')->insert([
                        'product_id'  => $item->product_id,
                        'size_id'     => $item->size_id,
                        'change_type' => 'order', // ✨ ĐÃ SỬA: Đồng bộ theo enum('import','export','order','cancel_order')
                        'quantity'    => $item->quantity,
                        'price'       => $item->price, // ✨ ĐÃ THÊM: Lưu giá bán của sản phẩm từ bảng order_items
                        'note'        => "Hệ thống tự động xuất cho đơn hàng #" . $id . " (Khách: " . $currentOrder->name_guest . ")",
                        'created_by'  => \Illuminate\Support\Facades\Auth::id() ?? null,
                        'created_at'  => now()
                    ]);
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('message', '⚠️ Có lỗi hệ thống khi trừ kho: ' . $e->getMessage());
            }
        }

        // Tiến hành cập nhật trạng thái mới cho đơn hàng
        DB::table('order')->where('id', $id)->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('message', 'Cập nhật trạng thái đơn hàng, trừ kho và lưu lịch sử thành công! ✅');
    }

    // 3. Lấy chi tiết đơn hàng qua AJAX
    public function detail($id)
    {
        $order = DB::table('order')->where('id', $id)->first();

        if (!$order) {
            return response()->json(['error' => 'Không tìm thấy đơn hàng'], 404);
        }

        $items = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('sizes', 'order_items.size_id', '=', 'sizes.id')
            ->where('order_items.order_id', $id)
            ->select(
                'order_items.quantity',
                'order_items.price',
                'products.name as product_name',
                'sizes.size_number as size_name'
            )
            ->get();

        return response()->json([
            'order' => $order,
            'items' => $items
        ]);
    }
}
