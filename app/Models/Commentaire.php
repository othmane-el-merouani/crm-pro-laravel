<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = [
        'utilisateur_id',
        'objet_type',
        'objet_id',
        'contenu',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function objet()
    {
        return $this->morphTo('objet', 'objet_type', 'objet_id');
    }
}
