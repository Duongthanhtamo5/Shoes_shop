<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class SizeController extends Controller
{
    public function index()
{
    // 1. Lấy tất cả các size gốc
    $sizes = DB::table('sizes')->get();

    // 2. Lấy danh sách chi tiết các mẫu giày ứng với từng size
    $sizeDetails = DB::table('product_size')
        ->join('sizes', 'sizes.id', '=', 'product_size.size_id')
        ->join('products', 'products.id', '=', 'product_size.product_id')
        ->select(
            'product_size.id as id',
            'product_size.size_id',
            'products.name as product_name',
            'product_size.inventory',
            'product_size.price'
        )
        ->get()
        ->groupBy('size_id'); // Gom nhóm theo size_id

    return view('admin.other.sizes.indexs', compact('sizes', 'sizeDetails'));
}


    public function updatePrices(Request $request)
{
    if ($request->has('prices')) {
        // Sử dụng Transaction để đảm bảo cập nhật an toàn
        DB::transaction(function () use ($request) {
            foreach ($request->prices as $pivotId => $newPrice) {
                // Cập nhật lại giá vào bảng trung gian product_size dựa trên id của dòng đó
                DB::table('product_size')
                    ->where('id', $pivotId)
                    ->update([
                        'price' => $newPrice,
                        'updated_at' => now()
                    ]);
            }
        });
    }

    // Quay lại trang trước đó và tặng kèm một thông báo thông thái
    return redirect()->back()->with('success', 'Đã cập nhật giá theo từng size thành công!');
}
}
