<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalActivite extends Model
{
    protected $fillable = [
        'utilisateur_id',
        'action',
        'objet_type',
        'objet_id',
        'ip',
        'user_agent',
        'donnees_avant',
        'donnees_apres',
    ];

    protected $casts = [
        'donnees_avant' => 'array',
        'donnees_apres' => 'array',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function objet()
    {
        return $this->morphTo('objet', 'objet_type', 'objet_id');
    }

    // Helper to log any action from anywhere in the app
    public static function log(
        string $action,
        ?string $objetType = null,
        ?int $objetId = null,
        ?array $avant = null,
        ?array $apres = null
    ): static {
        return static::create([
            'utilisateur_id' => session('user_id'),
            'action'         => $action,
            'objet_type'     => $objetType,
            'objet_id'       => $objetId,
            'ip'             => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'donnees_avant'  => $avant,
            'donnees_apres'  => $apres,
        ]);
    }
}
