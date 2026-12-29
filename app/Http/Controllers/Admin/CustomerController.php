<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $customers = User::where('role', 'customer')->withCount('invitations')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.customers', compact('customers', 'q'));
    }

    public function toggle(User $user)
    {
        abort_unless($user->isCustomer(), 404);
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->name.($user->is_active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }
}
