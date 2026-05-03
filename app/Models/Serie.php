<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Serie extends Model
{
    public const MEDIA_TYPES = [
        'serie' => 'Series',
        'livro' => 'Livros',
        'jogo' => 'Jogos',
        'filme' => 'Filmes',
        'anime' => 'Animes',
    ];

    protected $table = 'series';

    protected $fillable = [
        'media_type',
        'name',
        'genre',
        'status',
        'summary',
        'finished_note',
        'card_color',
    ];
}
