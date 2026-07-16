<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    use HasFactory;


    protected $fillable = [
        'name',
        'email',
        'password',
        'balance',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'balance' => 'decimal:2',
        'is_admin' => 'boolean',
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function purchasedBooks()
    {
        return $this->belongsToMany(Book::class, 'purchases')->withTimestamps();
    }

    /**
     * Санҷиши он ки корбар ин китобро харидааст ё не.
     */
    public function hasPurchased(Book $book): bool
    {
        return $this->purchases()->where('book_id', $book->id)->exists();
    }
}
