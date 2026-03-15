<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class PermissionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'description' => $this->description,
            'createdAt' => $this->created_at->toIsoString(), // Formato ISO 8601 per le date [cite: 87]
            'updatedAt' => $this->updated_at->toIsoString(), // Formato ISO 8601 per le date [cite: 87]
        ];
    }
}