<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'createdAt' => $this->created_at->toIsoString(), // snake -> camelCase [cite: 87]
            'updatedAt' => $this->updated_at->toIsoString(), // snake -> camelCase [cite: 87]

            // Carica la relazione con i permessi SOLO se è stata pre-caricata con with() [cite: 87]
            'permissions' => PermissionResource::collection($this->whenLoaded('permissions')),
        ];
    }
}