<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Profil extends Model
{
    /** @use HasFactory<\Database\Factories\ProfilFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['avatar', 'bio', 'user_id'];

    public function newUniqueId() : string
    {
        return (string) Str::uuid();
    }

    public function user() : BelongsTo
    {
    return $this->belongsTo(User::class);
    }

}
