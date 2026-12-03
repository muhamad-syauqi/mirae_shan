<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    private const CATS = ['Reguler', 'VIP', 'VVIP'];
    private const PREFIX = ['Reguler' => 'R', 'VIP' => 'V', 'VVIP' => 'W'];

    private function own(Invitation $inv): Invitation
    {
        abort_unless((int) $inv->user_id === (int) Auth::id(), 404);
        return $inv;
    }

    private function mine(Invitation $inv, Guest $guest): Guest
    {
        $this->own($inv);
        abort_unless((int) $guest->invitation_id === (int) $inv->id, 404);
        return $guest;
    }

    private function nextCode(Invitation $inv, string $cat): string
    {
        $n = $inv->guests()->where('category', $cat)->count() + 1;
        do {
            $code = self::PREFIX[$cat] . str_pad((string) $n++, 3, '0', STR_PAD_LEFT);
        } while ($inv->guests()->where('code', $code)->exists());
        return $code;
    }

    private function fields(): array
    {
        return [
            'name' => 'required|string|max:120',
            'category' => 'required|in:Reguler,VIP,VVIP',
            'table_no' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:25',
            'pax' => 'nullable|integer|min:1|max:20',
        ];
    }

    public function store(Request $r, Invitation $invitation)
    {
        $inv = $this->own($invitation);
        $d = $r->validate($this->fields());
        $d['pax'] = $d['pax'] ?? 1;
        $inv->guests()->create($d + ['code' => $this->nextCode($inv, $d['category'])]);
        return back()->with('ok', 'Tamu ditambahkan.');
    }

    /** Satu tamu per baris: Nama, Kategori, Meja, No HP, Jumlah */
    public function import(Request $r, Invitation $invitation)
    {
        $inv = $this->own($invitation);
        $r->validate(['list' => 'required|string|max:100000']);
        $added = 0;
        foreach (preg_split('/\R/', $r->input('list')) as $line) {
            $p = array_map('trim', str_getcsv($line));
            if (empty($p[0])) {
                continue;
            }
            $cat = collect(self::CATS)->first(fn ($c) => strcasecmp($c, $p[1] ?? '') === 0) ?? 'Reguler';
            $inv->guests()->create([
                'code' => $this->nextCode($inv, $cat),
                'name' => mb_substr($p[0], 0, 120),
                'category' => $cat,
                'table_no' => ($p[2] ?? '') !== '' ? mb_substr($p[2], 0, 20) : null,
                'phone' => ($p[3] ?? '') !== '' ? mb_substr($p[3], 0, 25) : null,
                'pax' => max(1, min(20, (int) ($p[4] ?? 1))),
            ]);
            $added++;
        }
        return back()->with('ok', "$added tamu diimpor.");
    }

    public function edit(Invitation $invitation, Guest $guest)
    {
        return view('guests.edit', ['inv' => $this->own($invitation), 'guest' => $this->mine($invitation, $guest)]);
    }

    public function update(Request $r, Invitation $invitation, Guest $guest)
    {
        $d = $r->validate($this->fields());
        $d['pax'] = $d['pax'] ?? 1;
        $this->mine($invitation, $guest)->update($d);
        return redirect()->route('invitations.show', $invitation)->with('ok', 'Data tamu disimpan.');
    }

    /** Check in / check out manual dari daftar tamu. */
    public function checkin(Request $r, Invitation $invitation, Guest $guest)
    {
        $g = $this->mine($invitation, $guest);
        match ($r->input('do')) {
            'in' => $g->update(['checked_in_at' => now(), 'checked_out_at' => null]),
            'out' => $g->update(['checked_out_at' => now()]),
            default => $g->update(['checked_in_at' => null, 'checked_out_at' => null]),
        };
        return back();
    }

    public function destroy(Invitation $invitation, Guest $guest)
    {
        $this->mine($invitation, $guest)->delete();
        return back()->with('ok', 'Tamu dihapus.');
    }

    public function bulkDestroy(Request $r, Invitation $invitation)
    {
        $inv = $this->own($invitation);
        $ids = array_filter((array) $r->input('ids'));
        $n = $ids ? $inv->guests()->whereIn('id', $ids)->delete() : 0;
        return back()->with('ok', "$n tamu dihapus.");
    }

    /** Format kode,nama,kategori,meja: bisa ditempel langsung ke menu Impor di aplikasi Mirae.shan. */
    public function export(Invitation $invitation)
    {
        $inv = $this->own($invitation);
        $clean = fn ($v) => str_replace([',', "\r", "\n"], ' ', (string) $v);
        return response()->streamDownload(function () use ($inv, $clean) {
            foreach ($inv->guests()->orderBy('code')->get() as $g) {
                echo implode(',', [$g->code, $clean($g->name), $g->category, $clean($g->table_no)]) . "\n";
            }
        }, 'tamu-' . $inv->slug . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}