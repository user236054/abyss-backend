<?php

namespace App\Http\Resources;

use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TopicResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $signed = ! (bool) $this->is_anonym;
        $avatar = $signed ? ($this->user?->profil?->avatar) : null;

        return [
        'is_anonym' => $this->is_anonym,
        'id' => $this->id,
        'title' => $this->title,
        'content' => $this->content,
        'user' => $signed ? [
            'pseudo' => $this->user?->pseudo,
            'avatar' => $avatar,
            'avatar_url' => $avatar ? url('/storage/'.$avatar) : null,
        ] : null,
        'created_at' => $this->created_at,
        'watch_topic' => $this->watch_topic,
        ];
    }
}
