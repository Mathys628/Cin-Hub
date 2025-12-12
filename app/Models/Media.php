<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    /** @use HasFactory<\Database\Factories\MediaFactory> */
    use HasFactory;

    protected $fillable = ['type', 'url', 'description', 'film_id'];
    protected $table = 'medias';
    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function isExternal()
    {
        return str_starts_with($this->url, 'http');
    }
}
