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
        'duration',
        'type',
        'artist',
        'director',
        'play_count',
    ];

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }
}