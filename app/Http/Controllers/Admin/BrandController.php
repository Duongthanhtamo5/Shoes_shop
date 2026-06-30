<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
     public function index()
    {
        // 1. Lấy tất cả thương hiệu gốc trong hệ thống
        $brands = DB::table('brands')->get();

        // 2. Lấy danh sách sản phẩm và gom nhóm theo brand_id để biết thương hiệu đó có những giày nào
        $brandProducts = DB::table('products')
            ->select('id', 'name', 'price', 'brand_id', 'img')
            ->get()
            ->groupBy('brand_id'); // Gom nhóm sản phẩm theo id thương hiệu

        // Truyền cả 2 dữ liệu này ra ngoài View
        return view('admin.other.brands.indexb', compact('brands', 'brandProducts'));
    }

   public function store(Request $request)
    {
        // 1. ✨ BỔ SUNG VALIDATE: Kiểm tra trùng lặp tên và slug trong bảng brands
        $request->validate([
            'name' => 'required|max:255|unique:brands,name',
        ], [
            'name.unique' => 'Thương hiệu này đã tồn tại trong hệ thống rồi!',
        ]);

        // 2. Nếu không trùng, tiến hành lưu bình thường
        DB::table('brands')->insert([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'img'        => '',
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('message', 'Thêm thương hiệu mới thành công! 🔥');
    }
}

