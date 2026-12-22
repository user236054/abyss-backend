<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Reply extends Model
{
    /** @use HasFactory<\Database\Factories\ReplyFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
    'content',
    'user_id',
    'topic_id',
    'reply_id'
    ];

    public function user() : BelongsTo
    {

    return $this->belongsTo(User::class);
    }

    public function topic() : BelongsTo
    {
    return $this->belongsTo(Topic::class);
    
    }
    public function replies() : HasMany
    {
    return $this->hasMany(Reply::class, 'parent_reply_id');
    }

    public function newUniqueId() : string
    {
        return (string) Str::uuid();
    }

    public function parentReply(): BelongsTo
{
    return $this->belongsTo(Reply::class, 'parent_reply_id');
}
    
}
