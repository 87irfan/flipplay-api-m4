<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'title',
        'genre',
        'score',
        'type',
        'episodes',
        'chapters',
    ];

    protected $casts = [
        'score'    => 'float',
        'episodes' => 'integer',
        'chapters' => 'integer',
    ];

    public function watchlistedBy()
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }
}