<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Nghiệp vụ Admin: Thêm mới sản phẩm và đồng bộ kích cỡ size
     */
    public function storeProduct(array $data)
    {
        return DB::transaction(function () use ($data) {
            $productId = DB::table('products')->insertGetId([
                'name'        => $data['name'],
                'slug'        => Str::slug($data['name']),
                'img'         => $data['img'] ?? null,
                'category_id' => $data['category_id'] ?? null, // Đồng bộ nhất quán key
                'brand_id'    => $data['brand_id'] ?? null,    // Đồng bộ nhất quán key
                'price'       => $data['price'],
                'status'      => $data['status'],
                'detail'      => $data['detail'] ?? null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            if (!empty($data['sizes']) && is_array($data['sizes'])) {
                $insertData = [];
                foreach ($data['sizes'] as $sizeId => $sizeInfo) {
                    if (isset($sizeInfo['active']) && $sizeInfo['active'] == '1') {
                        $insertData[] = [
                            'product_id' => $productId,
                            'size_id'    => $sizeId,
                            'inventory'  => $sizeInfo['inventory'] ?? 0,
                            'price'      => $sizeInfo['price'] ?? $data['price'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
                if (!empty($insertData)) {
                    DB::table('product_size')->insert($insertData);
                }
            }

            return $productId;
        });
    }

    public function updateProduct(int $id, array $data)
    {
        $updateData = [
            'name'        => $data['name'],
            'slug'        => Str::slug($data['name']),
            'brand_id'    => $data['brand_id'],
            'category_id' => $data['category_id'],
            'status'      => $data['status'],
            'detail'      => $data['detail'] ?? null,
            'updated_at'  => now()
        ];

        if (isset($data['img']) && !empty($data['img'])) {
            $updateData['img'] = $data['img'];
        }

        return DB::table('products')
            ->where('id', $id)
            ->update($updateData);
    }


    public function deleteProduct(int $id)
    {
        return DB::transaction(function () use ($id) {
            DB::table('product_size')->where('product_id', $id)->delete();
            return DB::table('products')->where('id', $id)->delete();
        });
    }
}
