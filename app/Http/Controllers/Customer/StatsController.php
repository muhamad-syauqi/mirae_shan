<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\InvitationStats;

class StatsController extends Controller
{
    public function show(Invitation $invitation, InvitationStats $stats)
    {
        $this->own($invitation);
        session(['current_invitation' => $invitation->id]);

        return view('customer.stats', ['invitation' => $invitation, 's' => $stats->for($invitation)]);
    }
}
