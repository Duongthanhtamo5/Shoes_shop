<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Tiếp nhận từ khóa tìm kiếm từ ô nhập liệu
        $keyword = $request->input('keyword');

        // 1. LẤY DANH SÁCH KHÁCH HÀNG (Có tích hợp bộ lọc tìm kiếm 3 trong 1)
        $allCustomersQuery = DB::table('users')
            ->leftJoin('order', 'users.id', '=', 'order.user_id')
            ->leftJoin('order_items', 'order.id', '=', 'order_items.order_id')
            ->where('users.role', '=', 'customer');

        // 🔥 ĐÃ SỬA: Tìm kiếm kết hợp theo Tên, Email HOẶC Số điện thoại (phone)
        if (!empty($keyword)) {
            $allCustomersQuery->where(function($query) use ($keyword) {
                $query->where('users.name', 'LIKE', "%{$keyword}%")
                      ->orWhere('users.email', 'LIKE', "%{$keyword}%")
                      ->orWhere('users.phone', 'LIKE', "%{$keyword}%"); // Trùng khớp một phần SĐT
            });
        }

        $allCustomers = $allCustomersQuery->select(
                'users.id',
                'users.name',
                'users.email',
                'users.phone',
                'users.created_at',
                DB::raw('COUNT(DISTINCT order.id) as total_orders'),
                DB::raw('IFNULL(SUM(order_items.quantity), 0) as total_products'),
                DB::raw('IFNULL(SUM(order.total_amount), 0) as total_spent')
            )
            ->groupBy('users.id', 'users.name', 'users.email', 'users.phone', 'users.created_at')
            ->orderBy('users.id', 'desc')
            ->get();

        // 2. LẤY DANH SÁCH ĐỀ XUẤT 5 - 10 KHÁCH HÀNG VIP (Giữ nguyên Top 10)
        $vipCustomers = DB::table('users')
            ->leftJoin('order', 'users.id', '=', 'order.user_id')
            ->leftJoin('order_items', 'order.id', '=', 'order_items.order_id')
            ->where('users.role', '=', 'customer')
            ->select(
                'users.id',
                'users.name',
                'users.phone',
                DB::raw('COUNT(DISTINCT order.id) as total_orders'),
                DB::raw('IFNULL(SUM(order_items.quantity), 0) as total_products'),
                DB::raw('IFNULL(SUM(order.total_amount), 0) as total_spent')
            )
            ->groupBy('users.id', 'users.name', 'users.phone')
            ->having('total_spent', '>', 0)
            ->orderBy('total_spent', 'desc')
            ->limit(10)
            ->get();

        return view('admin.users.index', compact('allCustomers', 'vipCustomers', 'keyword'));
    }
}
