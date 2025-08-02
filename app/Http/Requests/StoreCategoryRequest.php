<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only allow managers or cashiers
        return $this->user()->hasAnyRole(['manager', 'cashier']);
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:100|unique:categories,name,' . $this->route('category'),
            'description' => 'nullable|string|max:500',
        ];
    }
}
