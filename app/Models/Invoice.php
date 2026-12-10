<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'sale_id',
        'invoice_number',
        'total',
        'status',
        'due_date'
    ];

    // Invoice belongs to a sale
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
