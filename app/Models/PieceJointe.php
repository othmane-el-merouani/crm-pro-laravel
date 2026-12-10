<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PieceJointe extends Model
{
    protected $fillable = [
        'objet_type',
        'objet_id',
        'nom_fichier',
        'chemin',
        'mime',
        'taille',
        'uploaded_by',
    ];

    public function objet()
    {
        return $this->morphTo('objet', 'objet_type', 'objet_id');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Human readable file size
    public function getTailleHumainAttribute(): string
    {
        $bytes = $this->taille ?? 0;
        if ($bytes < 1024)       return $bytes . ' B';
        if ($bytes < 1048576)    return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }

    // Icon based on mime type
    public function getIconeAttribute(): string
    {
        if (!$this->mime) return 'fa-file';
        if (str_contains($this->mime, 'pdf'))   return 'fa-file-pdf';
        if (str_contains($this->mime, 'image')) return 'fa-file-image';
        if (str_contains($this->mime, 'word'))  return 'fa-file-word';
        if (str_contains($this->mime, 'excel') || str_contains($this->mime, 'spreadsheet')) return 'fa-file-excel';
        if (str_contains($this->mime, 'zip'))   return 'fa-file-archive';
        return 'fa-file-alt';
    }
}
