<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interaction extends Model
{
    protected $fillable = [
        'objet_type',
        'objet_id',
        'type',
        'date_heure',
        'resume',
        'created_by',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
    ];

    public function objet()
    {
        return $this->morphTo('objet', 'objet_type', 'objet_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'appel'   => 'fa-phone',
            'email'   => 'fa-envelope',
            'reunion' => 'fa-handshake',
            'note'    => 'fa-sticky-note',
            default   => 'fa-comment',
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            'appel'   => '#43e97b',
            'email'   => '#6c63ff',
            'reunion' => '#38f9d7',
            'note'    => '#ffc107',
            default   => '#aaaaaa',
        };
    }
}
