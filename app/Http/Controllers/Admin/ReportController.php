<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = Carbon::now()->startOfMonth()->subMonths($i);
            $end = $start->copy()->endOfMonth();
            $months[] = [
                'label' => $start->translatedFormat('F Y'),
                'customers' => User::where('role', 'customer')->whereBetween('created_at', [$start, $end])->count(),
                'invitations' => Invitation::whereBetween('created_at', [$start, $end])->count(),
                'revenue' => (float) Payment::where('status', 'paid')->whereBetween('paid_at', [$start, $end])->sum('amount'),
            ];
        }

        return view('admin.report', [
            'months' => $months,
            'totalRevenue' => (float) Payment::where('status', 'paid')->sum('amount'),
            'topTemplates' => Invitation::selectRaw('template_id, count(*) as total')->groupBy('template_id')->orderByDesc('total')->with('template')->take(5)->get(),
        ]);
    }

    public function export()
    {
        $rows = ['Kode Pesanan,Customer,Email,Paket,Nominal,Status,Tanggal Bayar'];
        foreach (Payment::with(['user', 'package'])->orderBy('id')->get() as $p) {
            $rows[] = implode(',', array_map(fn ($v) => '"'.str_replace('"', '""', (string) $v).'"', [
                $p->order_code, $p->user->name, $p->user->email, $p->package->name, $p->amount, $p->status_label, $p->paid_at?->format('Y-m-d H:i'),
            ]));
        }

        return response(implode("\n", $rows)."\n", 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-pembayaran.csv"',
        ]);
    }
}
