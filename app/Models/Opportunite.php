<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunite extends Model
{
    protected $fillable = [
        'prospect_id',
        'pipeline_vente_id',
        'owner_id',
        'titre',
        'valeur_estimee',
        'probabilite',
        'etape',
        'date_cloture_prevue',
    ];

    protected $casts = [
        'date_cloture_prevue' => 'date',
        'valeur_estimee'      => 'decimal:2',
    ];

    public function prospect()
    {
        return $this->belongsTo(Prospect::class);
    }

    public function pipeline()
    {
        return $this->belongsTo(PipelineVente::class, 'pipeline_vente_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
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

    public function ticketsLies()
    {
        return $this->hasMany(TicketSupportLie::class);
    }
}
