<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestQrCode;
use App\Models\GuestWish;
use App\Models\Invitation;
use App\Models\InvitationView;
use App\Models\Rsvp;
use App\Services\QrService;
use Illuminate\Http\Request;

class PublicInvitationController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $invitation = Invitation::with(['template', 'content', 'events', 'galleries'])->where('slug', $slug)->firstOrFail();
        abort_unless($invitation->isPublished(), 404);

        if ($invitation->isExpired()) {
            return response()->view('invitation.expired', compact('invitation'), 410);
        }

        $guest = $this->guestFromToken($invitation, $request->query('to'));
        InvitationView::create(['invitation_id' => $invitation->id, 'guest_id' => $guest?->id, 'viewed_at' => now()]);

        return view('invitation.show', $this->payload($invitation, $guest, false));
    }

    /** Pratinjau draf untuk pemilik (tidak dihitung sebagai kunjungan). */
    public function preview(Invitation $invitation)
    {
        $this->own($invitation);
        $invitation->load(['template', 'content', 'events', 'galleries']);

        return view('invitation.show', $this->payload($invitation, null, true));
    }

    public function rsvp(Request $request, string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $guest = $this->guestFromToken($invitation, $request->input('to'));
        $max = $invitation->config['rsvp']['max_person'] ?? 5;

        $data = $request->validate([
            'name' => [$guest ? 'nullable' : 'required', 'string', 'max:150'],
            'status' => ['required', 'in:hadir,tidak_hadir,ragu'],
            'total_person' => ['nullable', 'integer', 'min:1', 'max:'.$max],
        ]);

        if (! $guest) {
            $guest = Guest::where('invitation_id', $invitation->id)->whereRaw('lower(name) = ?', [mb_strtolower($data['name'])])->first();
            if (! $guest) {
                if ($invitation->guests()->count() >= $invitation->guestLimit()) {
                    return back()->withErrors(['name' => 'Kuota tamu undangan ini sudah penuh.'])->withInput();
                }
                $guest = Guest::create([
                    'invitation_id' => $invitation->id,
                    'guest_code' => Guest::nextCode($invitation->id),
                    'name' => $data['name'],
                    'group' => 'lainnya',
                    'tier' => 'reguler',
                ]);
            }
        }

        Rsvp::updateOrCreate(['guest_id' => $guest->id], [
            'status' => $data['status'],
            'total_person' => $data['status'] === 'hadir' ? ($data['total_person'] ?? 1) : 1,
            'responded_at' => now(),
        ]);

        return redirect()->to(route('invitation.show', $slug).($request->filled('to') ? '?to='.$request->input('to') : '').'#rsvp')
            ->with('rsvp_ok', 'Terima kasih, konfirmasi kehadiran Anda sudah kami terima.');
    }

    public function wish(Request $request, string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $guest = $this->guestFromToken($invitation, $request->input('to'));

        $data = $request->validate([
            'sender_name' => [$guest ? 'nullable' : 'required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:500'],
        ]);

        GuestWish::create([
            'invitation_id' => $invitation->id,
            'guest_id' => $guest?->id,
            'sender_name' => $data['sender_name'] ?: $guest->name,
            'message' => $data['message'],
        ]);

        return redirect()->to(route('invitation.show', $slug).($request->filled('to') ? '?to='.$request->input('to') : '').'#guestbook')
            ->with('wish_ok', 'Ucapan Anda sudah terkirim. Terima kasih!');
    }

    /** Halaman QR milik tamu (Figma: "qr tamu"). */
    public function qr(string $token)
    {
        $qr = GuestQrCode::where('token', $token)->where('is_active', true)->with('guest.invitation.events')->firstOrFail();

        return view('qr.guest', [
            'qr' => $qr,
            'guest' => $qr->guest,
            'invitation' => $qr->guest->invitation,
            'svg' => QrService::svg($qr->payload, 360),
        ]);
    }

    public function qrSvg(string $token)
    {
        $qr = GuestQrCode::where('token', $token)->where('is_active', true)->with('guest')->firstOrFail();

        return response(QrService::svg($qr->payload, 600), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-'.$qr->guest->guest_code.'.svg"',
        ]);
    }

    private function guestFromToken(Invitation $invitation, ?string $token): ?Guest
    {
        if (! $token) {
            return null;
        }
        $qr = GuestQrCode::where('token', $token)->with('guest.rsvp')->first();

        return $qr && $qr->guest->invitation_id === $invitation->id ? $qr->guest : null;
    }

    private function payload(Invitation $invitation, ?Guest $guest, bool $preview): array
    {
        return [
            'invitation' => $invitation,
            'config' => $invitation->config,
            'events' => $invitation->events,
            'photos' => $invitation->galleries->where('type', 'photo'),
            'music' => $invitation->galleries->firstWhere('type', 'music'),
            'wishes' => $invitation->wishes()->where('is_visible', true)->take(30)->get(),
            'guest' => $guest,
            'token' => $guest?->qr?->token,
            'preview' => $preview,
        ];
    }
}
