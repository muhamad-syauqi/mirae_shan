<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guest extends Model
{
    protected $fillable = ['code', 'name', 'category', 'table_no', 'phone', 'pax', 'checked_in_at', 'checked_out_at'];

    protected $casts = ['checked_in_at' => 'datetime', 'checked_out_at' => 'datetime'];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    /** Konfirmasi kehadiran terbaru dari tamu ini. */
    public function rsvp(): HasOne
    {
        return $this->hasOne(Rsvp::class)->latestOfMany();
    }

    public function waUrl(Invitation $inv): string
    {
        $text = $inv->renderTemplate($this->name, $inv->qrUrl($this));
        $p = preg_replace('/\D+/', '', (string) $this->phone);
        if (str_starts_with($p, '0')) {
            $p = '62' . substr($p, 1);
        }
        return 'https://wa.me/' . $p . '?text=' . rawurlencode($text);
    }
}