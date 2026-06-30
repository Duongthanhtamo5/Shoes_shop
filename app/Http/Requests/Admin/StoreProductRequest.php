<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Cho phép thực hiện kiểm tra dữ liệu
    }

    public function rules(): array
    {
        return [
            'name'   => 'required|max:255',
            'price'  => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'   => '⚠️ Vui lòng nhập tên sản phẩm!',
            'name.max'        => '⚠️ Tên sản phẩm không được vượt quá 255 ký tự!',
            'price.required'  => '⚠️ Vui lòng nhập giá sản phẩm!',
            'price.numeric'   => '⚠️ Giá sản phẩm phải là một số hợp lệ!',
            'price.min'       => '⚠️ Giá sản phẩm không được nhỏ hơn 0đ!',
            'status.required' => '⚠️ Vui lòng chọn trạng thái sản phẩm!',
            'status.in'       => '⚠️ Trạng thái lựa chọn không hợp lệ!',
        ];
    }
}
