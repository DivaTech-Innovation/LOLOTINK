<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = [
        'name',
        'specialist',
        'bio',
        'image'
    ];

    // RELATION
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}