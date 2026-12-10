<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prospect extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'societe',
        'telephone',
        'email',
        'source',
        'statut',
        'created_by',
    ];

    public function opportunites()
    {
        return $this->hasMany(Opportunite::class);
    }

    public function interactions()
    {
        return $this->morphMany(Interaction::class, 'objet');
    }

    public function commentaires()
    {
        return $this->morphMany(Commentaire::class, 'objet');
    }

    public function taches()
    {
        return $this->morphMany(TacheCRM::class, 'objet');
    }

    // Full name helper
    public function getNomCompletAttribute()
    {
        return trim($this->nom . ' ' . $this->prenom);
    }
}
