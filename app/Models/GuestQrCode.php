<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestQrCode extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    /** Teks yang dikodekan di dalam QR. */
    public function getPayloadAttribute(): string
    {
        return rtrim((string) config('mirae.qr_base_url'), '/') !== ''
            ? rtrim(config('mirae.qr_base_url'), '/').'/'.$this->token
            : $this->token;
    }
}
