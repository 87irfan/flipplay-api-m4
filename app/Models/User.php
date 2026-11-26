public function favorites()
    {
        return $this->belongsToMany(Media::class, 'media_user')->withTimestamps();
    }