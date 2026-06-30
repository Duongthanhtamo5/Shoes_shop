<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules()
{
    return [
        'name'     => 'required|string|max:255',
        'img'      => 'required|string',
        'price'    => 'required|numeric', // Kiểm tra xem giá có phải là số không
        'detail'   => 'required|string',
        'category' => 'required', // Khớp với name="category" ở file Blade
        'brand'    => 'required', // Khớp với name="brand" ở file Blade
    ];
}
}
