<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal'
    ];

    // Item belongs to a sale
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // Item is a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
