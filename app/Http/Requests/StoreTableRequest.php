<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Table;

class StoreTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Allow manager and cashier to manage tables
        return $this->user()->hasAnyRole(['manager', 'cashier']);
    }

    public function rules(): array
    {
        $tableId = $this->route('table')?->id;

        return [
            'name'   => 'required|string|max:50|unique:tables,name,' . $tableId,
            'seats'  => 'required|integer|min:1|max:20',
            'status' => 'required|in:'
                . Table::STATUS_FREE . ','
                . Table::STATUS_OCCUPIED . ','
                . Table::STATUS_RESERVED,
        ];
    }
}
