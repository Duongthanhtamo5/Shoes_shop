<?php

namespace App\Services\Admin;

use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Nghiệp vụ: Xử lý lưu phiếu nhập kho
     */
    public function handleImport(array $data)
    {
        $productId = $data['product_id'];
        $sizeId    = $data['size_id'];
        $quantity  = $data['quantity'];
        $price     = $data['price'];
        $note      = $data['note'] ?? null;

        DB::transaction(function () use ($productId, $sizeId, $quantity, $price, $note) {
            // 1. Ghi lịch sử biến động vào bảng inventory_logs
            DB::table('inventory_logs')->insert([
                'product_id'  => $productId,
                'size_id'     => $sizeId,
                'change_type' => 'import',
                'quantity'    => $quantity,
                'price'       => $price,
                'note'        => $note,
                'created_at'  => now(),
            ]);

            // 2. Kiểm tra xem cặp sản phẩm + size đã có bản ghi ở product_size chưa
            $checkExist = DB::table('product_size')
                            ->where('product_id', $productId)
                            ->where('size_id', $sizeId)
                            ->exists();

            if ($checkExist) {
                // Nếu đã có: Cộng dồn tồn kho và cập nhật giá nhập mới
                DB::statement("UPDATE product_size SET inventory = inventory + ?, price = ? WHERE product_id = ? AND size_id = ?", [
                    $quantity, $price, $productId, $sizeId
                ]);
            } else {
                // Nếu chưa có: Tạo mới dòng liên kết giá và size
                DB::table('product_size')->insert([
                    'product_id' => $productId,
                    'size_id'    => $sizeId,
                    'inventory'  => $quantity,
                    'price'      => $price,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        });
    }

    /**
     * Nghiệp vụ: Xử lý lưu phiếu xuất kho thủ công (Trả hàng lỗi, chuyển kho...)
     */
    public function handleExport(array $data)
    {
        $productId = $data['product_id'];
        $sizeId    = $data['size_id'];
        $quantity  = $data['quantity'];
        $reason    = $data['reason'];

        // Lấy số lượng tồn hiện tại ra kiểm tra trước
        $currentInventory = DB::table('product_size')
            ->where('product_id', $productId)
            ->where('size_id', $sizeId)
            ->first();

        if (!$currentInventory || $currentInventory->inventory < $quantity) {
            // Ném ngoại lệ để Controller bắt được và hiển thị thông báo ra View
            throw new \Exception('⚠️ Số lượng tồn kho hiện tại không đủ! (Tồn kho còn: ' . ($currentInventory->inventory ?? 0) . ' đôi)');
        }

        DB::transaction(function () use ($productId, $sizeId, $quantity, $reason) {
            // 1. Giảm số lượng tồn trong kho trực tiếp
            DB::table('product_size')
                ->where('product_id', $productId)
                ->where('size_id', $sizeId)
                ->decrement('inventory', $quantity);

            // 2. Lưu lại nhật ký log xuất kho thủ công
            DB::table('inventory_logs')->insert([
                'product_id'  => $productId,
                'size_id'     => $sizeId,
                'change_type' => 'export',
                'quantity'    => $quantity,
                'note'        => $reason,
                'created_at'  => now(),
            ]);
        });
    }
}
