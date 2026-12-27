<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'release_year' => $this->release_year,
            'genre' => $this->genre,
            'episodes' => $this->episodes,
            'aura' => $this->aura,
            'type' => $this->type,
            'synopsis' => $this->synopsis,
            'cover_image' => $this->cover_image,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
        ];
    }
}
