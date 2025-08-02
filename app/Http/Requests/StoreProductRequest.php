<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['manager', 'cashier']);
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:150|unique:products,name,' . $productId . ',id,category_id,' . $this->category_id,
            'description'   => 'nullable|string|max:1000',
            'price'         => 'required|numeric|min:0',
            'cost'          => 'required|numeric|min:0',
            'photo'         => ($this->isMethod('POST') ? 'nullable|' : 'nullable|') . 'image|mimes:jpg,jpeg,png|max:2048',
            'is_available'  => 'sometimes|boolean',
        ];
    }
}
