<?php

namespace App\Http\Controllers;

use App\Models\Invitation;

abstract class Controller
{
    /** Pastikan undangan milik user yang sedang login. */
    protected function own(Invitation $invitation): Invitation
    {
        abort_unless($invitation->user_id === auth()->id(), 404);

        return $invitation;
    }
}
