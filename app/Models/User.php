<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laratrust\Contracts\LaratrustUser;
use Laratrust\Traits\HasRolesAndPermissions;

class User extends Authenticatable implements LaratrustUser
{
    use HasRolesAndPermissions;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'status',
        'photo',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // User might be a client
    public function client()
    {
        return $this->hasOne(Client::class);
    }

    // User (employee) has many sales
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
