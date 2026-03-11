<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = ['volume_id', 'chapter_number', 'read', 'user_id'];

    public function volume()
    {
        return $this->belongsTo(Volume::class);
    }
}
