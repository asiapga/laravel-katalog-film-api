<?php

namespace App\Models;

use Database\Factories\FilmFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    /** @use HasFactory<FilmFactory> */
    use HasFactory;

    protected $fillable = ['title', 'genre', 'duration'];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
        ];
    }
}
