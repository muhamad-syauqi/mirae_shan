<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $ids = Invitation::where('user_id', $user->id)->pluck('id');
        $guests = Guest::whereIn('invitation_id', $ids);
        $total = (clone $guests)->count();
        $present = (clone $guests)->whereNotNull('checked_in_at')->count();
        $startOfMonth = now()->startOfMonth();

        return view('customer.dashboard', [
            'user' => $user,
            'totalInvitations' => $ids->count(),
            'totalGuests' => $total,
            'present' => $present,
            'percent' => $total ? round($present / $total * 100) : 0,
            'newInvitations' => Invitation::where('user_id', $user->id)->where('created_at', '>=', $startOfMonth)->count(),
            'newGuests' => Guest::whereIn('invitation_id', $ids)->where('created_at', '>=', $startOfMonth)->count(),
            'newPresent' => Guest::whereIn('invitation_id', $ids)->where('checked_in_at', '>=', $startOfMonth)->count(),
            'latest' => Invitation::with('template')->where('user_id', $user->id)->latest()->take(5)->get(),
        ]);
    }
}
