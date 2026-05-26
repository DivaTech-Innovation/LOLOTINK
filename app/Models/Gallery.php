<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'galleries';

    protected $fillable = [
        'artist_id',
        'title',
        'description',
        'image'
    ];

    // RELATION
    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}