<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Order;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        // waiter & cashier can create orders
        return $this->user()->hasAnyRole(['waiter', 'cashier']);
    }

    public function rules(): array
    {
        return [
            'table_id'       => 'required|exists:tables,id',
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.note'       => 'nullable|string|max:255',
        ];
    }
}
