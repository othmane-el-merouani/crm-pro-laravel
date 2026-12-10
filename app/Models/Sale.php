<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'client_id',
        'user_id',
        'total',
        'status',
        'notes'
    ];

    // Sale belongs to a client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Sale was made by an employee (user)
    public function employee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Sale has many items
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    // Sale has one invoice
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
