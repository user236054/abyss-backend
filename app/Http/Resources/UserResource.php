<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
        'pseudo' => $this->pseudo,
        'fingerprint' => $this->fingerprint,
        'fingerprint_end_date' => $this->fingerprint_end_date,
        'blocked_at' => $this->blacked_at,
        'created_at' => $this->created_at,
        //'public_key' => $this-> public_key,
        ];
    }
}
