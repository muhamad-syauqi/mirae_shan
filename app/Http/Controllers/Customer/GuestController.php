<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\GuestImporter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class GuestController extends Controller
{
    public function index(Request $request, Invitation $invitation)
    {
        $this->own($invitation);
        session(['current_invitation' => $invitation->id]);

        $q = trim((string) $request->query('q'));
        $group = $request->query('grup');

        $guests = $invitation->guests()->with(['rsvp', 'qr'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('guest_code', 'like', "%$q%")))
            ->when($group && array_key_exists($group, config('mirae.groups')), fn ($query) => $query->where('group', $group))
            ->orderBy('id')->paginate(10)->withQueryString();

        return view('customer.guests.index', [
            'invitation' => $invitation, 'guests' => $guests, 'q' => $q, 'group' => $group,
            'limit' => $invitation->guestLimit(), 'count' => $invitation->guests()->count(),
        ]);
    }

    public function store(Request $request, Invitation $invitation)
    {
        $this->own($invitation);

        if ($invitation->guests()->count() >= $invitation->guestLimit()) {
            return back()->with('error', 'Kuota tamu paket Anda sudah penuh ('.$invitation->guestLimit().' tamu).');
        }

        $data = $this->validated($request);
        $invitation->guests()->create($data + ['guest_code' => Guest::nextCode($invitation->id)]);

        return back()->with('success', 'Tamu ditambahkan.');
    }

    public function update(Request $request, Invitation $invitation, Guest $guest)
    {
        $this->own($invitation);
        abort_unless($guest->invitation_id === $invitation->id, 404);
        $guest->update($this->validated($request));

        return back()->with('success', 'Data tamu diperbarui.');
    }

    public function destroy(Invitation $invitation, Guest $guest)
    {
        $this->own($invitation);
        abort_unless($guest->invitation_id === $invitation->id, 404);
        $guest->delete();

        return back()->with('success', 'Tamu dihapus.');
    }

    public function bulkDestroy(Request $request, Invitation $invitation)
    {
        $this->own($invitation);
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        $n = $invitation->guests()->whereIn('id', $ids)->delete();

        return back()->with('success', "$n tamu dihapus.");
    }

    public function import(Request $request, Invitation $invitation, GuestImporter $importer)
    {
        $this->own($invitation);
        $request->validate(['file' => ['required', 'file', 'max:5120']]);

        try {
            $r = $importer->import($invitation, $request->file('file'), $invitation->guestLimit());
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $msg = "{$r['created']} tamu berhasil diimpor.";
        if ($r['skipped']) {
            $msg .= " {$r['skipped']} baris dilewati (nama kosong atau kuota penuh).";
        }

        return back()->with('success', $msg);
    }

    public function template()
    {
        $csv = "Nama,Telepon,Kategori,Tier,Meja\nBudi Santoso,081234567890,Keluarga,Reguler,A1\nSiti Rahma,081298765432,Teman,VIP,B2\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-daftar-tamu.csv"',
        ]);
    }

    public function export(Invitation $invitation)
    {
        $this->own($invitation);
        $rows = ['Kode,Nama,Telepon,Kategori,Tier,Meja,RSVP,Check-in'];
        foreach ($invitation->guests()->with('rsvp')->orderBy('id')->get() as $g) {
            $rows[] = implode(',', array_map(fn ($v) => '"'.str_replace('"', '""', (string) $v).'"', [
                $g->guest_code, $g->name, $g->phone, $g->group_label, $g->tier_label, $g->table_number,
                $g->rsvp ? config('mirae.rsvp_status')[$g->rsvp->status] : '-',
                $g->checked_in_at ? $g->checked_in_at->format('Y-m-d H:i') : 'Belum',
            ]));
        }

        return response(implode("\n", $rows)."\n", 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="tamu-'.$invitation->slug.'.csv"',
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'group' => ['required', Rule::in(array_keys(config('mirae.groups')))],
            'tier' => ['required', Rule::in(array_keys(config('mirae.tiers')))],
            'table_number' => ['nullable', 'string', 'max:10'],
        ]);
    }
}
