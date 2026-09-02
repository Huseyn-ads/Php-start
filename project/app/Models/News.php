<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Str;

class News extends Model
{
     protected $fillable = [
        'title',
        'slug',
        'image',
        'category',
        'description',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }
        });
}}
