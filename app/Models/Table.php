<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = ['name', 'seats', 'status'];

    // Status constants
    public const STATUS_FREE     = 'free';
    public const STATUS_OCCUPIED = 'occupied';
    public const STATUS_RESERVED = 'reserved';

    /**
     * A table has many orders.
     */
    public function orders()
    {
        //return $this->hasMany(Order::class);
    }
}
