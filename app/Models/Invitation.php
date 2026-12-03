<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Invitation extends Model
{
    public const DEFAULT_TEMPLATE = "Kepada Yth. Bapak/Ibu/Saudara/i *{nama_tamu}*\n\nDengan hormat, kami mengundang Anda ke pernikahan {mempelai}. Untuk keterangan lengkap, silakan buka tautan berikut:\n{link_undangan}\n\nTerima kasih.";

    protected $fillable = [
        'user_id', 'slug', 'groom', 'bride', 'event_date', 'event_time', 'venue', 'address',
        'maps_url', 'opening', 'message', 'primary_color', 'accent_color', 'font',
        'theme', 'cover', 'wa_template',
    ];

    protected $casts = ['event_date' => 'date'];

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function coverUrl(): ?string
    {
        return $this->cover ? Storage::disk('public')->url($this->cover) : null;
    }

    public function templateText(): string
    {
        return $this->wa_template ?: self::DEFAULT_TEMPLATE;
    }

    public function renderTemplate(string $name, string $link): string
    {
        return str_replace(
            ['{nama_tamu}', '{link_undangan}', '{mempelai}'],
            [$name, $link, $this->groom . ' & ' . $this->bride],
            $this->templateText()
        );
    }

    /** Alamat dasar undangan publik. Isi ini di kolom "Alamat URL untuk QR" pada aplikasi Mirae.shan. */
    public function baseUrl(): string
    {
        return route('invitation.public', $this->slug);
    }

    /** Isi QR tamu: URL + ?kode=KODE, sesuai format yang dibaca aplikasi scan. */
    public function qrUrl(Guest $g): string
    {
        return $this->baseUrl() . '?kode=' . rawurlencode($g->code);
    }
}