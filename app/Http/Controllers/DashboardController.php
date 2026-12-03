<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $ids = Invitation::where('user_id', Auth::id())->pluck('id');
        $stats = [
            'invitations' => $ids->count(),
            'guests' => (int) Guest::whereIn('invitation_id', $ids)->sum('pax'),
            'wishes' => Rsvp::whereIn('invitation_id', $ids)->whereNotNull('message')->where('message', '!=', '')->count(),
        ];
        return view('dashboard', compact('stats'));
    }
}