<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    protected $fillable = [
        'cle',
        'valeur',
        'groupe',
        'description',
    ];

    // Helper to get a setting by key
    public static function get(string $cle, $default = null)
    {
        $param = static::where('cle', $cle)->first();
        return $param ? $param->valeur : $default;
    }

    // Helper to set a setting
    public static function set(string $cle, $valeur)
    {
        return static::updateOrCreate(
            ['cle' => $cle],
            ['valeur' => $valeur]
        );
    }
}
