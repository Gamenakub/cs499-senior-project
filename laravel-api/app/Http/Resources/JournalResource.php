<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JournalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'issn' => $this->issn,

            'issues_count' => $this->volumes_count ?? null,
            'articles_count' => $this->articles_count ?? null,

            'issues' => VolumeResource::collection(
                $this->whenLoaded('volumes')
            ),
        ];
    }
}
