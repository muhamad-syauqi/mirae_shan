<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Invitation $invitation)
    {
        $this->own($invitation);
        session(['current_invitation' => $invitation->id]);

        return view('customer.staff', ['invitation' => $invitation, 'staff' => $invitation->staff()->get()]);
    }

    /** Buat akun petugas scanner dan tugaskan ke undangan ini. */
    public function store(Request $request, Invitation $invitation)
    {
        $this->own($invitation);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create($data + ['role' => 'scanner']);
        $invitation->staff()->attach($user->id);

        return back()->with('success', 'Petugas '.$user->name.' ditambahkan.');
    }

    public function destroy(Invitation $invitation, User $user)
    {
        $this->own($invitation);
        abort_unless($invitation->staff()->whereKey($user->id)->exists(), 404);
        $invitation->staff()->detach($user->id);
        if ($user->isScanner() && $user->assignedInvitations()->doesntExist()) {
            $user->delete();
        }

        return back()->with('success', 'Petugas dihapus.');
    }
}
