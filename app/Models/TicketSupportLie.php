<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketSupportLie extends Model
{
    protected $fillable = [
        'opportunite_id',
        'ticket_id',
    ];

    public function opportunite()
    {
        return $this->belongsTo(Opportunite::class);
    }
}
