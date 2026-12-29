<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class InvitationGallery extends Model
{
    protected $guarded = [];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function getUrlAttribute(): string
    {
        return str_starts_with($this->file_path, 'http') ? $this->file_path : Storage::disk('public')->url($this->file_path);
    }
}
