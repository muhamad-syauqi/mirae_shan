<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\QrService;
use Illuminate\Support\Str;

class QrController extends Controller
{
    public function index(Invitation $invitation)
    {
        $this->own($invitation);
        session(['current_invitation' => $invitation->id]);

        $guests = $invitation->guests()->with('qr')->orderBy('id')->paginate(12);

        return view('customer.qr.index', compact('invitation', 'guests'));
    }

    public function svg(Invitation $invitation, Guest $guest)
    {
        $this->own($invitation);
        abort_unless($guest->invitation_id === $invitation->id, 404);

        return response(QrService::svg($guest->qr->payload, 600), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-'.$guest->guest_code.'.svg"',
        ]);
    }

    /** Buat ulang token QR tamu (mis. bila QR bocor). QR lama otomatis tidak berlaku. */
    public function regenerate(Invitation $invitation, Guest $guest)
    {
        $this->own($invitation);
        abort_unless($guest->invitation_id === $invitation->id, 404);
        $guest->qr()->update(['token' => Str::random(40), 'is_active' => true]);

        return back()->with('success', 'QR baru dibuat untuk '.$guest->name.'. QR lama tidak berlaku lagi.');
    }
}
