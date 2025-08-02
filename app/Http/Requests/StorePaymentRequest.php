<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Order;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only cashiers can record payments
        return $this->user()->hasRole('cashier');
    }

    public function rules(): array
    {
        return [
            'order_id' => [
                'required',
                'exists:orders,id',
                // Order must be open and unpaid
                function($attribute, $value, $fail) {
                    $order = Order::find($value);
                    if (!$order || $order->status !== Order::STATUS_OPEN) {
                        $fail('Only open orders can be paid.');
                    }
                }
            ],
            'amount'   => 'required|numeric|min:0',
            'method'   => 'required|in:cash,card',
        ];
    }
}
