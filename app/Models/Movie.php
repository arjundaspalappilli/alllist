<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'language',
        'year',
        'poster',
        'watched',
        'user_id',
    ];
}
