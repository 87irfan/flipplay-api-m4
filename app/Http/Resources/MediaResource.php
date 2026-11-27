<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $scoreFormatted = number_format($this->score, 2);

        $data = [
            'id'           => $this->id,
            'title'        => $this->title,
            'type'         => $this->type,
            'genre'        => $this->genre,
            'score'        => $this->score,
            'collected_by' => $this->whenLoaded('users', function () {
                return $this->users->map(fn ($user) => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ]);
            }),
        ];

        if ($this->type === 'anime') {
            $data['episodes'] = $this->episodes;
            $data['details']  = "[ANIME] Judul: {$this->title} | Genre: {$this->genre} | Score: {$scoreFormatted} | Episode: {$this->episodes}";
        } else {
            $data['chapters'] = $this->chapters;
            $data['details']  = "[MANGA] Judul: {$this->title} | Genre: {$this->genre} | Score: {$scoreFormatted} | Chapter: {$this->chapters}";
        }

        return $data;
    }
}