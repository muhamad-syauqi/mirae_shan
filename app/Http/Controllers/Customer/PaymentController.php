<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        return view('customer.payments.index', [
            'payments' => Payment::with(['package', 'invitation'])->where('user_id', auth()->id())->latest()->get(),
        ]);
    }

    public function package(Invitation $invitation)
    {
        $this->own($invitation);

        return view('customer.payments.package', [
            'invitation' => $invitation->load('package'),
            'packages' => Package::where('is_active', true)->orderBy('price')->get(),
        ]);
    }

    public function store(Request $request, Invitation $invitation)
    {
        $this->own($invitation);
        $package = Package::where('is_active', true)->findOrFail($request->validate(['package_id' => ['required', 'integer']])['package_id']);

        $free = (float) $package->price <= 0;
        $payment = Payment::create([
            'user_id' => auth()->id(),
            'package_id' => $package->id,
            'invitation_id' => $invitation->id,
            'order_code' => 'MS-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
            'amount' => $package->price,
            'method' => $free ? 'gratis' : 'transfer',
            'status' => $free ? 'paid' : 'pending',
            'paid_at' => $free ? now() : null,
        ]);

        if ($free) {
            $invitation->update(['package_id' => $package->id]);

            return redirect()->route('invitations.editor', $invitation)->with('success', 'Paket '.$package->name.' aktif. Undangan siap dipublikasikan.');
        }

        return redirect()->route('payments.index')->with('success', 'Pesanan '.$payment->order_code.' dibuat. Selesaikan pembayaran, lalu admin akan mengonfirmasi.');
    }
}
