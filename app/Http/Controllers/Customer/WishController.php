<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\GuestWish;
use App\Models\Invitation;

class WishController extends Controller
{
    public function index(Invitation $invitation)
    {
        $this->own($invitation);
        session(['current_invitation' => $invitation->id]);

        return view('customer.wishes', ['invitation' => $invitation, 'wishes' => $invitation->wishes()->paginate(15)]);
    }

    public function toggle(Invitation $invitation, GuestWish $wish)
    {
        $this->own($invitation);
        abort_unless($wish->invitation_id === $invitation->id, 404);
        $wish->update(['is_visible' => ! $wish->is_visible]);

        return back();
    }

    public function destroy(Invitation $invitation, GuestWish $wish)
    {
        $this->own($invitation);
        abort_unless($wish->invitation_id === $invitation->id, 404);
        $wish->delete();

        return back()->with('success', 'Ucapan dihapus.');
    }
}
