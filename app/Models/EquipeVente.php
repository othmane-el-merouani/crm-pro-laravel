<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipeVente extends Model
{
    protected $fillable = [
        'nom',
        'manager_id',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function membres()
    {
        return $this->hasMany(MembreEquipeVente::class);
    }
}
