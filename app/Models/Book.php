<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'language',
        'year',
        'cover',
        'user_id',
    ];

    public function volumes()
    {
        return $this->hasMany(Volume::class);
    }

    public function isFullyRead(): bool
    {
        return $this->volumes()
            ->whereHas('chapters', fn($q) => $q->where('read', false))
            ->doesntExist();
    }
}
