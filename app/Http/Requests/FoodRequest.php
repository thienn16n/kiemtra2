<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FoodRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
{
    return [
        'name' => 'required|min:3',
        'price' => 'required|numeric|min:1000',
        'category' => 'required',
        'quantity' => 'required|integer|min:1',
    ];
}

public function messages()
{
    return [
        'name.required' => 'Vui lòng nhập tên món',
        'price.numeric' => 'Giá phải là số',
        'category.required' => 'Chọn loại sản phẩm',
        'quantity.min' => 'Số lượng phải > 0',
    ];
}
}
