<?php

namespace App\Services;

use App\Models\Invitation;
use Illuminate\Support\Carbon;

class InvitationStats
{
    public function for(Invitation $inv): array
    {
        $guests = $inv->guests()->with('rsvp')->get();
        $total = $guests->count();
        $present = $guests->whereNotNull('checked_in_at')->count();
        $rsvp = $guests->pluck('rsvp')->filter();

        $groups = [];
        foreach (config('mirae.groups') as $key => $label) {
            $n = $guests->where('group', $key)->count();
            $groups[] = ['key' => $key, 'label' => $label, 'count' => $n, 'percent' => $total ? round($n / $total * 100) : 0];
        }

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $total - $present,
            'present_percent' => $total ? round($present / $total * 100) : 0,
            'absent_percent' => $total ? round(($total - $present) / $total * 100) : 0,
            'rsvp_hadir' => $rsvp->where('status', 'hadir')->count(),
            'rsvp_tidak' => $rsvp->where('status', 'tidak_hadir')->count(),
            'rsvp_ragu' => $rsvp->where('status', 'ragu')->count(),
            'rsvp_belum' => $total - $rsvp->count(),
            'groups' => $groups,
            'views' => $inv->views()->count(),
            'scans' => $inv->scanLogs()->count(),
            'series' => $this->series($rsvp),
        ];
    }

    /** Jumlah RSVP hadir / tidak hadir per hari (11 hari terakhir). */
    private function series($rsvp, int $days = 11): array
    {
        $end = Carbon::today();
        $out = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = $end->copy()->subDays($i);
            $day = $rsvp->filter(fn ($r) => $r->responded_at && $r->responded_at->isSameDay($d));
            $out[] = [
                'label' => $d->translatedFormat('j M'),
                'hadir' => $day->where('status', 'hadir')->count(),
                'tidak' => $day->where('status', 'tidak_hadir')->count(),
            ];
        }

        return $out;
    }
}
