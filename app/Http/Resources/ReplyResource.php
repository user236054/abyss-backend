<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Topic;
class ReplyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'reply_id' => $this->id,
        'topic_title' => $this->topic->title,
        'topic_id' => $this-> topic_id,
        'content' => $this-> content,
        'is_anonyme' => $this-> is_anonym,
        'user_id' => $this-> user_id,
        'parent_reply_id' => $this-> parent_reply_id,
        'creted_at' => $this-> created_at
        ];
    }
}
