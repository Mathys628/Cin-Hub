<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acteur extends Model
{
    /** @use HasFactory<\Database\Factories\ActeurFactory> */
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'nationalite',
    ];

    /**
     * Relation plusieurs-à-plusieurs avec Film via la table pivot "participe"
     * Contient le rôle de l'acteur et la note
     */
    public function films()
    {
        return $this->belongsToMany(Film::class, 'participe')
            ->withPivot(['role', 'note'])
            ->withTimestamps();
    }
}
