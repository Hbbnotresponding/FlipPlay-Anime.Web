<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'title',
        'release_year',
        'genre',
        'episodes',
        'aura',
        'type',
        'synopsis',
        'cover_path',
        'cover_url',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getCoverImageAttribute(): ?string
    {
        if ($this->cover_path !== null) {
            return Storage::disk('public')->url($this->cover_path);
        }

        return $this->cover_url;
    }
}
