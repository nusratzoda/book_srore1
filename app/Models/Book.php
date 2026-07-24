<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'category_id',
        'author',
        'description',
        'price',
        'cover_path', // диски "public" — сурати муқова, кушода барои ҳама
        'file_path',  // диски "local" — файли аслии китоб, ХУСУСӢ
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
