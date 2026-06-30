<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Cho phép thực thi validation
    }

    public function rules(): array
    {
        // Nếu đang gọi route xử lý NHẬP KHO
        if ($this->isMethod('post') && $this->routeIs('admin.inventory.import.store')) {
            return [
                'product_id' => 'required|exists:products,id',
                'size_id'    => 'required|exists:sizes,id',
                'quantity'   => 'required|integer|min:1',
                'price'      => 'required|numeric|min:0',
                'note'       => 'nullable|string|max:255'
            ];
        }

        // Nếu đang gọi route xử lý XUẤT KHO THỦ CÔNG
        if ($this->isMethod('post') && $this->routeIs('admin.inventory.export.store')) {
            return [
                'product_id' => 'required|exists:products,id',
                'size_id'    => 'required|exists:sizes,id',
                'quantity'   => 'required|integer|min:1',
                'reason'     => 'required|string|max:255'
            ];
        }

        return [];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => '⚠️ Vui lòng chọn sản phẩm!',
            'product_id.exists'   => '⚠️ Sản phẩm được chọn không hợp lệ!',
            'size_id.required'    => '⚠️ Vui lòng chọn kích cỡ size!',
            'size_id.exists'      => '⚠️ Kích cỡ size không hợp lệ!',
            'quantity.required'   => '⚠️ Vui lòng nhập số lượng!',
            'quantity.integer'    => '⚠️ Số lượng bắt buộc phải là số nguyên!',
            'quantity.min'        => '⚠️ Số lượng tối thiểu phải từ 1 đôi trở lên!',
            'price.required'      => '⚠️ Vui lòng nhập giá nhập kho!',
            'price.numeric'       => '⚠️ Giá nhập kho phải là một số hợp lệ!',
            'price.min'           => '⚠️ Giá nhập kho không được nhỏ hơn 0đ!',
            'reason.required'     => '⚠️ Vui lòng nhập lý do xuất kho!',
        ];
    }
}
