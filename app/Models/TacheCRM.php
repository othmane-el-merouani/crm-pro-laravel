<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TacheCRM extends Model
{
    protected $table = 'taches_crm';

    protected $fillable = [
        'owner_id',
        'objet_type',
        'objet_id',
        'titre',
        'description',
        'date_echeance',
        'priorite',
        'statut',
    ];

    protected $casts = [
        'date_echeance' => 'date',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Polymorphic — links to any model
    public function objet()
    {
        return $this->morphTo('objet', 'objet_type', 'objet_id');
    }

    // Helper to get a human-readable object type label
    public function getObjetLabelAttribute(): string
    {
        $map = [
            'App\\Models\\Prospect'    => 'Prospect',
            'App\\Models\\Opportunite' => 'Opportunity',
            'App\\Models\\Client'      => 'Client',
        ];
        return $map[$this->objet_type] ?? ($this->objet_type ? class_basename($this->objet_type) : '—');
    }
}
