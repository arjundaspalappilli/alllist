<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Volume extends Model
{
    protected $fillable = ['book_id', 'name', 'user_id'];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
}
