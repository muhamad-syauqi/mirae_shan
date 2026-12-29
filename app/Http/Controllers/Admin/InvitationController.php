<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));
        $invitations = Invitation::with(['user', 'template', 'package'])->withCount('guests')
            ->when(in_array($status, ['draft', 'published', 'archived'], true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('title', 'like', "%$q%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%"))))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.invitations', compact('invitations', 'status', 'q'));
    }

    public function archive(Invitation $invitation)
    {
        $invitation->update(['status' => $invitation->status === 'archived' ? 'draft' : 'archived']);

        return back()->with('success', 'Status undangan diperbarui.');
    }
}
