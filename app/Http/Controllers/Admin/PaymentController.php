<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $payments = Payment::with(['user', 'package', 'invitation'])
            ->when(in_array($status, ['pending', 'paid', 'failed', 'expired'], true), fn ($q) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.payments', compact('payments', 'status'));
    }

    public function update(Request $request, Payment $payment)
    {
        $status = $request->validate(['status' => ['required', 'in:paid,failed,expired']])['status'];

        $payment->update(['status' => $status, 'paid_at' => $status === 'paid' ? now() : null]);

        if ($status === 'paid') {
            // Paket aktif setelah pembayaran dikonfirmasi.
            $payment->invitation()->update(['package_id' => $payment->package_id]);
        }

        return back()->with('success', 'Pembayaran '.$payment->order_code.' ditandai '.$payment->fresh()->status_label.'.');
    }
}
