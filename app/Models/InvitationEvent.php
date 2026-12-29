<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationEvent extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function getTimeLabelAttribute(): string
    {
        $start = substr($this->start_time, 0, 5);
        $end = $this->end_time ? ' - '.substr($this->end_time, 0, 5) : '';

        return str_replace(':', '.', $start.$end).' WIB';
    }

    public function getStartsAtAttribute()
    {
        return $this->event_date->copy()->setTimeFromTimeString($this->start_time);
    }
}
