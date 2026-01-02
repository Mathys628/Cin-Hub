<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Participe extends Pivot
{
    use HasFactory;

    protected $table = 'participe';

    protected $fillable = [
        'film_id',
        'acteur_id',
        'role',
        'note',
    ];

    public $timestamps = true; //
}
