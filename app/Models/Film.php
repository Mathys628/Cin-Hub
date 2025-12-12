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
        'note'
    ];

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }


    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    public function getAfficheAttribute()
    {
        return $this->medias->first()?->url;
    }
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'film_genre');
    }

    public function acteurs()
    {
        return $this->belongsToMany(Acteur::class, 'participe')
            ->withPivot(['role', 'note'])
            ->withTimestamps();
    }


}
