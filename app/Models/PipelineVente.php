<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Opportunite;

class PipelineVente extends Model
{
    protected $fillable = [
        'nom',
        'etapes',
    ];

    protected $casts = [
        'etapes' => 'array',
    ];

    public function opportunites()
    {
        return $this->hasMany(Opportunite::class);
    }
}
