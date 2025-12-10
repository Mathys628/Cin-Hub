<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    /** @use HasFactory<\Database\Factories\FilmFactory> */
    use HasFactory;
    protected $casts = [
        'note' => 'float',
    ];

    protected $fillable = [
        'titre',
        'date_sortie',
        'synopsis',
        'duree',
        'note',
        'media'
    ];

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

}
