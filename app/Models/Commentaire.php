<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commentaire extends Model
{
    use HasFactory;

    protected $table = 'commentaires';

    protected $fillable = [
        'titre',
        'content',
        'statut',
        'note',
        'user_id',
        'film_id',
    ];

    /**
     * Le film associé à ce commentaire.
     */
    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    /**
     * L'utilisateur auteur de ce commentaire.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }



}
