<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'effect' => $this->effect,
            'description' => $this->description,
            'uses_per_theme' => $this->uses_per_theme,
            'uses_per_game' => $this->uses_per_game,
            'is_available' => $this->is_available,
        ];
    }
}
