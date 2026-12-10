<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    protected $fillable = [
        'numero',
        'compte_client_id',
        'date',
        'statut',
        'total',
    ];

    protected $casts = [
        'date'  => 'date',
        'total' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'compte_client_id');
    }

    // Auto-generate quote number
    public static function generateNumero(): string
    {
        $last = static::latest()->first();
        $next = $last ? ((int) substr($last->numero, 4)) + 1 : 1;
        return 'DEV-' . str_pad($next, 5, '0', STR_PAD_LEFT);
    }
}
