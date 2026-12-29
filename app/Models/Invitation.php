<?php

namespace App\Models;

use App\Services\InvitationConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Invitation extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['wedding_date' => 'date', 'published_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function content(): HasOne
    {
        return $this->hasOne(InvitationContent::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(InvitationEvent::class)->orderBy('event_date')->orderBy('start_time');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(InvitationGallery::class)->orderBy('sort_order')->orderBy('id');
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(GuestWish::class)->latest();
    }

    public function views(): HasMany
    {
        return $this->hasMany(InvitationView::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'invitation_staff')->withTimestamps();
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getStatusLabelAttribute(): string
    {
        return ['draft' => 'Draft', 'published' => 'Aktif', 'archived' => 'Diarsipkan'][$this->status] ?? $this->status;
    }

    public function getPublicUrlAttribute(): string
    {
        return route('invitation.show', $this->slug);
    }

    /** Konfigurasi tampilan lengkap (default template + isi tersimpan). */
    public function getConfigAttribute(): array
    {
        return InvitationConfig::merge($this->template?->default_config ?? [], $this->content?->config ?? []);
    }

    public function ensureContent(): InvitationContent
    {
        return $this->content ?: $this->content()->create([
            'config' => InvitationConfig::merge($this->template?->default_config ?? [], []),
        ]);
    }

    public static function uniqueSlug(string $groom, string $bride): string
    {
        $base = Str::slug($groom.' '.$bride) ?: 'undangan';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** Batas jumlah tamu menurut paket (uji coba: 25). */
    public function guestLimit(): int
    {
        return $this->package?->max_guests ?? 25;
    }

    public function isExpired(): bool
    {
        if (! $this->published_at || ! $this->package) {
            return false;
        }

        return $this->published_at->copy()->addDays($this->package->active_days)->isPast();
    }
}
