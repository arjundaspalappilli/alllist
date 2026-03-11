<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    protected $fillable = [
        'title',
        'language',
        'year',
        'poster',
        'user_id',
    ];

    public function seasons()
    {
        return $this->hasMany(Season::class);
    }

    public function isFullyWatched(): bool
    {
        return $this->seasons()
            ->whereHas('episodes', fn($q) => $q->where('watched', false))
            ->doesntExist();
    }
}
