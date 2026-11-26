<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        $formattedDuration = sprintf('%02d:%02d', $minutes, $seconds);

        $data = [
            'id'                 => $this->id,
            'title'              => $this->title,
            'type'               => $this->type,
            'duration_seconds'   => $this->duration,
            'duration_formatted' => $formattedDuration,
            'play_count'         => $this->play_count,
        ];

        if ($this->type === 'lagu') {
            $data['artist'] = $this->artist;
            $data['now_playing_banner'] = "🎵 Memutar Lagu: {$this->title} - {$this->artist} [{$formattedDuration}]";
        } else {
            $data['director'] = $this->director;
            $data['now_playing_banner'] = "🎬 Menayangkan Film: {$this->title} (Sutradara: {$this->director}) [{$formattedDuration}]";
        }

        return $data;
    }
}