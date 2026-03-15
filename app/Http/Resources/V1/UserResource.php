<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'roleId' => $this->role_id,
            'createdAt' => $this->created_at->toIsoString(), // Formato ISO 8601 per le date [cite: 87]
            'updatedAt' => $this->updated_at->toIsoString(), // Formato ISO 8601 per le date [cite: 87]

            // Relazione caricata solo se richiesta con Eager Loading [cite: 87]
            'role' => RoleResource::make($this->whenLoaded('role')),
        ];
    }
}