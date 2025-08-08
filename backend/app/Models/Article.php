<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'source_name',
        'author',
        'title',
        'description',
        'url',
        'url_to_image',
        'published_at',
        'category',
    ];

    // If you want, you can also cast published_at to datetime
    protected $casts = [
        'published_at' => 'datetime',
    ];
}
