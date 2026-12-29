<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Guest extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['checked_in_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // Setiap tamu otomatis punya QR berisi token acak.
        static::created(function (Guest $guest) {
            $guest->qr()->create(['token' => Str::random(40)]);
        });
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function qr(): HasOne
    {
        return $this->hasOne(GuestQrCode::class);
    }

    public function rsvp(): HasOne
    {
        return $this->hasOne(Rsvp::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(GuestWish::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }

    public function getIsCheckedInAttribute(): bool
    {
        return $this->checked_in_at !== null;
    }

    public function getGroupLabelAttribute(): string
    {
        return config('mirae.groups')[$this->group] ?? $this->group;
    }

    public function getTierLabelAttribute(): string
    {
        return config('mirae.tiers')[$this->tier] ?? $this->tier;
    }

    /** Kode tamu berikutnya untuk sebuah undangan, mis. TS-001. */
    public static function nextCode(int $invitationId, string $prefix = 'TS'): string
    {
        $n = static::where('invitation_id', $invitationId)->count() + 1;
        do {
            $code = sprintf('%s-%03d', $prefix, $n++);
        } while (static::where('invitation_id', $invitationId)->where('guest_code', $code)->exists());

        return $code;
    }
}
