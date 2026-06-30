<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

// Nạp các file Request và Service của phân hệ Admin
use App\Http\Requests\Admin\StoreInventoryRequest;
use App\Services\Admin\InventoryService;

class InventoryController extends Controller
{
    protected $inventoryService;

    // Tiêm (Inject) lớp xử lý nghiệp vụ kho vào Controller
    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    // 1. Hiển thị Form nhập kho và danh sách lịch sử
    public function createImport()
    {
        $products = DB::table('products')->select('id', 'name')->get();
        $sizes = DB::table('sizes')->select('id', 'size_number')->get();

        $logs = DB::table('inventory_logs')
            ->join('products', 'inventory_logs.product_id', '=', 'products.id')
            ->join('sizes', 'inventory_logs.size_id', '=', 'sizes.id')
            ->leftJoin('users', 'inventory_logs.created_by', '=', 'users.id')
            ->where('inventory_logs.change_type', 'import')
            ->select(
                'inventory_logs.*',
                'inventory_logs.created_at as log_date',
                'products.name as product_name',
                'sizes.size_number',
                'users.name as user_name'
            )
            ->orderBy('inventory_logs.id', 'desc')
            ->take(10)
            ->get();

        return view('admin.inventory.import', compact('products', 'sizes', 'logs'));
    }

    // 2. Xử lý lưu phiếu nhập kho thông qua Service
    public function storeImport(StoreInventoryRequest $request)
    {
        $this->inventoryService->handleImport($request->all());

        return redirect()->back()->with('message', 'Nhập kho sản phẩm và cập nhật giá vốn thành công! 📥');
    }

    // 3. Hiển thị danh sách Log hệ thống kho
    public function systemLogs(Request $request)
    {
        $query = DB::table('inventory_logs')
            ->join('products', 'inventory_logs.product_id', '=', 'products.id')
            ->join('sizes', 'inventory_logs.size_id', '=', 'sizes.id')
            ->leftJoin('users', 'inventory_logs.created_by', '=', 'users.id')
            ->select(
                'inventory_logs.*',
                'products.name as product_name',
                'sizes.size_number',
                'users.name as user_name'
            );

        if ($request->has('type') && $request->type != '') {
            $query->where('inventory_logs.change_type', $request->type);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('products.name', 'like', '%' . $request->search . '%');
        }

        $logs = $query->orderBy('inventory_logs.id', 'desc')->paginate(20);

        return view('admin.inventory.logs', compact('logs'));
    }

    // 4. Hiển thị form tạo phiếu xuất kho
    public function createExport()
    {
        $products = DB::table('products')->get();
        $sizes = DB::table('sizes')->get();

        $logs = DB::table('inventory_logs')
            ->join('products', 'inventory_logs.product_id', '=', 'products.id')
            ->join('sizes', 'inventory_logs.size_id', '=', 'sizes.id')
            ->select('inventory_logs.*', 'products.name as product_name', 'sizes.size_number')
            ->whereIn('inventory_logs.change_type', ['import', 'export', 'order_export'])
            ->orderBy('inventory_logs.created_at', 'desc')
            ->get();

        return view('admin.inventory.export', compact('products', 'sizes', 'logs'));
    }

    // 5. Xem lịch sử toàn bộ biến động kho
    public function history()
    {
        $logs = DB::table('inventory_logs')
            ->join('products', 'inventory_logs.product_id', '=', 'products.id')
            ->join('sizes', 'inventory_logs.size_id', '=', 'sizes.id')
            ->select('inventory_logs.*', 'products.name as product_name', 'sizes.size_number')
            ->whereIn('inventory_logs.change_type', ['import', 'export', 'order_export'])
            ->orderBy('inventory_logs.created_at', 'desc')
            ->get();

        $products = DB::table('products')->get();
        $sizes = DB::table('sizes')->get();

        return view('admin.inventory.export_history', compact('logs', 'products', 'sizes'));
    }

    // 6. Xử lý xuất kho thủ công thông qua Service
    public function storeExport(StoreInventoryRequest $request)
    {
        try {
            $this->inventoryService->handleExport($request->all());
            return redirect()->back()->with('message', 'Tạo phiếu xuất kho thủ công và cập nhật tồn kho thành công! ✅');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', $e->getMessage());
        }
    }

    // 7. Gọi dữ liệu AJAX lịch sử nhập kho của từng sản phẩm riêng lẻ
    public function getImportHistoryAjax(Request $request)
    {
        $productId = $request->input('product_id');

        $logs = DB::table('inventory_logs')
            ->join('products', 'inventory_logs.product_id', '=', 'products.id')
            ->join('sizes', 'inventory_logs.size_id', '=', 'sizes.id')
            ->leftJoin('users', 'inventory_logs.created_by', '=', 'users.id')
            ->where('inventory_logs.change_type', 'import')
            ->where('inventory_logs.product_id', $productId)
            ->select(
                'inventory_logs.*',
                'inventory_logs.created_at as log_date',
                'products.name as product_name',
                'sizes.size_number',
                'users.name as user_name'
            )
            ->orderBy('inventory_logs.id', 'desc')
            ->get();

        $html = '';
        if ($logs->isEmpty()) {
            $html .= '<tr><td colspan="6" class="text-center text-muted py-4">📭 Sản phẩm này chưa có lịch sử nhập kho nào.</td></tr>';
        } else {
            foreach ($logs as $log) {
                $date = date('H:i d/m/Y', strtotime($log->log_date));
                $price = number_format($log->price ?? 0, 0, ',', '.') . 'đ';
                $total = number_format(($log->price ?? 0) * $log->quantity, 0, ',', '.') . 'đ';
                $user = $log->user_name ? $log->user_name : 'Hệ thống (Admin)';

                $html .= "<tr>
                    <td class='ps-3 text-muted'>{$date}</td>
                    <td class='text-center'><span class='badge bg-light text-dark border'>Size {$log->size_number}</span></td>
                    <td class='text-end text-primary fw-semibold'>{$price}</td>
                    <td class='text-center fw-bold text-success'>+{$log->quantity}</td>
                    <td class='text-end fw-bold text-danger'>{$total}</td>
                    <td class='pe-3 text-end text-secondary'>👤 {$user}</td>
                </tr>";
            }
        }

        return response()->json(['html' => $html]);
    }
}
