<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // 1. Báo cáo doanh thu chi tiết theo mốc thời gian
    public function revenueReport(Request $request)
    {
        // 1. Xử lý bộ lọc nhanh (Mặc định là tháng hiện tại)
        $filterType = $request->input('filter_type', 'month');

        switch ($filterType) {
            case 'today':
                $fromDate = now()->startOfDay()->format('Y-m-d');
                $toDate = now()->endOfDay()->format('Y-m-d');
                break;
            case 'week':
                $fromDate = now()->startOfWeek()->format('Y-m-d');
                $toDate = now()->endOfWeek()->format('Y-m-d');
                break;
            case 'month':
                $fromDate = now()->startOfMonth()->format('Y-m-d');
                $toDate = now()->endOfMonth()->format('Y-m-d');
                break;
            case 'year':
                $fromDate = now()->startOfYear()->format('Y-m-d');
                $toDate = now()->endOfYear()->format('Y-m-d');
                break;
            default:
                $fromDate = $request->input('from_date', now()->startOfMonth()->format('Y-m-d'));
                $toDate = $request->input('to_date', now()->endOfMonth()->format('Y-m-d'));
                break;
        }

        // 2. Lấy các đơn hàng thành công theo thời gian lọc
        $orders = DB::table('order')
            ->where('status', 'completed')
            ->whereBetween(DB::raw('DATE(created_at)'), [$fromDate, $toDate])
            ->get();

        // 3. Tính toán 4 chỉ số cốt lõi cho các thẻ thông tin
        $totalRevenue = $orders->sum('total_amount');
        $totalOrders = $orders->count();

        $totalShoesSold = DB::table('order_items')
            ->join('order', 'order_items.order_id', '=', 'order.id')
            ->where('order.status', 'completed')
            ->whereBetween(DB::raw('DATE(order.created_at)'), [$fromDate, $toDate])
            ->sum('order_items.quantity');

        // Tính toán Chi phí gốc (Tạm tính khoảng 65% giá bán nếu DB chưa lưu cụ thể giá nhập gốc)
        $totalCost = $totalRevenue * 0.65;
        $totalProfit = $totalRevenue - $totalCost;

        return view('admin.reports.revenue', compact(
            'totalRevenue', 'totalOrders', 'totalShoesSold', 'totalProfit', 'totalCost', 'fromDate', 'toDate', 'filterType'
        ));
    }


    
   // 2. Báo cáo chuyên sâu về số lượng sản phẩm/biến thể bán ra
    public function productReport(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->input('to_date', now()->endOfMonth()->format('Y-m-d'));

        // ✨ ĐÃ SỬA: Join thêm bảng 'sizes' dựa trên 'size_id' để lấy cột 'size_number' của bạn
        $productSales = DB::table('order_items')
            ->join('order', 'order_items.order_id', '=', 'order.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('sizes', 'order_items.size_id', '=', 'sizes.id') // <-- Thêm dòng này để kết nối bảng size
            ->where('order.status', 'completed')
            ->whereBetween(DB::raw('DATE(order.created_at)'), [$fromDate, $toDate])
            ->select(
                'products.name as product_name',
                'sizes.size_number as product_size', // <-- Lấy đúng cột size_number từ bảng sizes của bạn
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_amount')
            )
            ->groupBy('products.id', 'products.name', 'sizes.size_number') // <-- Group by theo size_number luôn
            ->orderBy('total_quantity', 'desc')
            ->get();

        return view('admin.reports.products', compact('productSales', 'fromDate', 'toDate'));
    }
}
