<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Topic extends Model
{
    /** @use HasFactory<\Database\Factories\TopicFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['title', 'content', 'user_id', 'is_anonym'];

    public function user() : BelongsTo
    {
    return $this->belongsTo(User::class);
    }
    public function replies() : HasMany
    {
    return $this->hasMany(Reply::class);
    }

    
    public function newUniqueId() : string
    {
        return (string) Str::uuid();
    }

    protected function casts(): array
{
    return [
        'content' => 'array',
    ];
}


}
