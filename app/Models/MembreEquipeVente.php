<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembreEquipeVente extends Model
{
    protected $fillable = [
        'equipe_vente_id',
        'utilisateur_id',
        'role',
    ];

    public function equipe()
    {
        return $this->belongsTo(EquipeVente::class, 'equipe_vente_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}
