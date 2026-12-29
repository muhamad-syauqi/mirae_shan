<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Payment;
use App\Models\ScanLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $m = now()->startOfMonth();

        return view('admin.dashboard', [
            'customers' => User::where('role', 'customer')->count(),
            'newCustomers' => User::where('role', 'customer')->where('created_at', '>=', $m)->count(),
            'invitations' => Invitation::count(),
            'newInvitations' => Invitation::where('created_at', '>=', $m)->count(),
            'guests' => Guest::count(),
            'newGuests' => Guest::where('created_at', '>=', $m)->count(),
            'scans' => ScanLog::count(),
            'newScans' => ScanLog::where('created_at', '>=', $m)->count(),
            'pendingPayments' => Payment::where('status', 'pending')->count(),
            'latest' => Invitation::with(['user', 'template'])->latest()->take(6)->get(),
        ]);
    }
}
