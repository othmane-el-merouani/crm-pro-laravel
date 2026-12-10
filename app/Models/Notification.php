<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'utilisateur_id',
        'type',
        'titre',
        'message',
        'lu_at',
        'canal',
        'meta',
    ];

    protected $casts = [
        'lu_at' => 'datetime',
        'meta'  => 'array',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function isLu(): bool
    {
        return $this->lu_at !== null;
    }

    public function markAsRead(): void
    {
        $this->update(['lu_at' => now()]);
    }

    // Helper to create a notification easily
    public static function notify(int $userId, string $type, string $titre, string $message, array $meta = []): static
    {
        return static::create([
            'utilisateur_id' => $userId,
            'type'           => $type,
            'titre'          => $titre,
            'message'        => $message,
            'meta'           => $meta,
        ]);
    }
}
