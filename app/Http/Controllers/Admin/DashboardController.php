<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Bắt bộ lọc thời gian từ Request, mặc định nếu không chọn là 'all' (Tất cả thời gian)
        $filter = $request->input('filter', 'all');
        $startDate = null;

        // Xác định mốc thời gian bắt đầu dựa theo bộ lọc
        switch ($filter) {
            case 'week':
                $startDate = now()->startOfWeek(); // Từ đầu tuần này
                break;
            case 'month':
                $startDate = now()->startOfMonth(); // Từ đầu tháng này
                break;
            case 'quarter':
                $startDate = now()->subMonths(3); // 1 Quý (3 tháng qua)
                break;
            case 'half_year':
                $startDate = now()->subMonths(6); // 2 Quý (6 tháng qua)
                break;
        }

        // =========================================================================
        // 1. THỐNG KÊ SỐ LIỆU CARD TRÊN CÙNG (ÁP DỤNG BỘ LỌC)
        // =========================================================================
        $revenueQuery = DB::table('order')->where('status', 'completed');
        $orderQuery = DB::table('order');
        $canceledQuery = DB::table('inventory_logs')->where('change_type', 'export');

        // Nếu có chọn bộ lọc thời gian cụ thể thì áp dụng điều kiện ngày tạo (created_at)
        if ($startDate) {
            $revenueQuery->where('created_at', '>=', $startDate);
            $orderQuery->where('created_at', '>=', $startDate);
            $canceledQuery->where('created_at', '>=', $startDate);
        }

        $totalRevenue = $revenueQuery->sum('total_amount');
        $totalOrders = $orderQuery->count();
        $totalCanceled = $canceledQuery->sum('quantity');

        // Mẫu giày và Tổng kho là số liệu thực tế ở hiện tại nên giữ nguyên không lọc ngày
        $totalProducts = DB::table('products')->count();
        $totalInventory = DB::table('product_size')->sum('inventory');

        // =========================================================================
        // 2. XỬ LÝ DỮ LIỆU BIỂU ĐỒ ĐƯỜNG ĐỘNG THEO BỘ LỌC
        // =========================================================================
        $revenueMonths = [];
        $revenueData = [];

        if ($filter == 'week') {
            // Hiện từ Thứ 2 đến Chủ Nhật tuần này
            $startOfWeek = now()->startOfWeek();
            for ($i = 0; $i < 7; $i++) {
                $currentDay = $startOfWeek->copy()->addDays($i);
                $amount = DB::table('order')
                    ->where('status', 'completed')
                    ->whereDate('created_at', $currentDay->format('Y-m-d'))
                    ->sum('total_amount');

                $revenueMonths[] = $currentDay->format('d/m');
                $revenueData[] = (int)$amount;
            }
        } elseif ($filter == 'month') {
            // Gom nhóm theo từng khoảng 5 ngày trong tháng hiện tại
            $daysInMonth = now()->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i += 5) {
                $endDay = min($i + 4, $daysInMonth);
                $amount = DB::table('order')
                    ->where('status', 'completed')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->whereBetween(DB::raw('DAY(created_at)'), [$i, $endDay])
                    ->sum('total_amount');

                $revenueMonths[] = "Ngày $i-$endDay";
                $revenueData[] = (int)$amount;
            }
        } elseif ($filter == 'quarter') {
            // Hiện 3 tháng gần nhất của quý hiện tại
            for ($i = 2; $i >= 0; $i--) {
                $targetMonth = now()->subMonths($i);
                $amount = DB::table('order')
                    ->where('status', 'completed')
                    ->whereMonth('created_at', $targetMonth->month)
                    ->whereYear('created_at', $targetMonth->year)
                    ->sum('total_amount');

                $revenueMonths[] = 'Tháng ' . $targetMonth->format('m/Y');
                $revenueData[] = (int)$amount;
            }
        } else {
            // Mặc định ('all' hoặc 'half_year') -> Giữ nguyên biểu đồ 6 tháng gốc của bạn
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i)->format('m/Y');
                $mNum = now()->subMonths($i)->format('m');
                $yNum = now()->subMonths($i)->format('Y');

                $amount = DB::table('order')
                    ->where('status', 'completed')
                    ->whereMonth('created_at', $mNum)
                    ->whereYear('created_at', $yNum)
                    ->sum('total_amount');

                $revenueMonths[] = 'Tháng ' . $month;
                $revenueData[] = (int)$amount;
            }
        }

        // =========================================================================
        // 3. TOP 5 SẢN PHẨM BÁN CHẠY NHẤT (CÓ ÁP DỤNG BỘ LỌC)
        // =========================================================================
        $topProductsQuery = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'));

        if ($startDate) {
            $topProductsQuery->where('order_items.created_at', '>=', $startDate);
        }

        $topProducts = $topProductsQuery->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        // =========================================================================
        // 4. LẤY 5 ĐƠN HÀNG MỚI NHẤT TRÊN HỆ THỐNG
        // =========================================================================
        $latestOrders = DB::table('order')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // Truyền thêm biến $filter sang view để giữ trạng thái cho select-box chọn
        return view('admin.dashboard.index', compact(
            'totalRevenue', 'totalOrders', 'totalProducts', 'totalInventory', 'totalCanceled',
            'revenueMonths', 'revenueData', 'topProducts', 'latestOrders', 'filter'
        ));
    }
}
