<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'cost',
        'photo',
        'is_available',
    ];

    /**
     * A Product belongs to a Category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * A Product may appear in many OrderItems.
     */
    public function orderItems()
    {
        //return $this->hasMany(OrderItem::class);
    }
}
