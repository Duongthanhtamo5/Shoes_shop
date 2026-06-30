<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SystemLogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('inventory_logs')
            ->join('products', 'inventory_logs.product_id', '=', 'products.id')
            ->join('sizes', 'inventory_logs.size_id', '=', 'sizes.id')
            ->leftJoin('users', 'inventory_logs.created_by', '=', 'users.id')
            ->select('inventory_logs.*', 'inventory_logs.created_at as log_date', 'products.name as product_name', 'sizes.size_number', 'users.name as user_name');

        $currentTab = $request->get('tab', 'all');

        if ($currentTab == 'import') $query->where('inventory_logs.change_type', 'import');
        elseif ($currentTab == 'order') $query->where('inventory_logs.change_type', 'order');
        elseif ($currentTab == 'cancel') $query->where('inventory_logs.change_type', 'cancel_order');

        if ($request->has('search') && $request->search != '') {
            $query->where('products.name', 'like', '%' . $request->search . '%');
        }

        $logs = $query->orderBy('inventory_logs.id', 'desc')->paginate(15);

        return view('admin.system_logs.index', compact('logs', 'currentTab'));
    }
}
