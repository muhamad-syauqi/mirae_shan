<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use App\Services\CheckInService;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function index(Request $request)
    {
        return view('scanner.index', ['invitations' => self::invitationsFor($request->user())->get()]);
    }

    public function show(Request $request, Invitation $invitation)
    {
        $this->authorizeScan($request->user(), $invitation);

        return view('scanner.show', [
            'invitation' => $invitation,
            'total' => $invitation->guests()->count(),
            'present' => $invitation->guests()->whereNotNull('checked_in_at')->count(),
            'recent' => $invitation->scanLogs()->with('guest')->latest('scanned_at')->latest('id')->take(8)->get(),
        ]);
    }

    public function scan(Request $request, Invitation $invitation, CheckInService $service)
    {
        $this->authorizeScan($request->user(), $invitation);
        $value = $request->validate(['value' => ['required', 'string', 'max:255']])['value'];

        return response()->json(self::format($service->scan($invitation, $value, $request->user()), $invitation));
    }

    /** Undangan yang boleh di-scan: petugas -> yang ditugaskan; customer -> miliknya. */
    public static function invitationsFor(User $user)
    {
        return $user->isScanner()
            ? $user->assignedInvitations()->where('invitations.status', 'published')
            : Invitation::where('user_id', $user->id);
    }

    public static function canScan(User $user, Invitation $invitation): bool
    {
        return $user->isScanner()
            ? $user->assignedInvitations()->whereKey($invitation->id)->exists()
            : $invitation->user_id === $user->id;
    }

    public static function format(array $r, Invitation $invitation): array
    {
        $g = $r['guest'];

        return [
            'result' => $r['result'],
            'message' => $r['message'],
            'guest' => $g ? [
                'id' => $g->id, 'code' => $g->guest_code, 'name' => $g->name,
                'group' => $g->group_label, 'tier' => $g->tier, 'tier_label' => $g->tier_label,
                'table' => $g->table_number, 'checked_in_at' => $g->checked_in_at?->toIso8601String(),
            ] : null,
            'present' => $invitation->guests()->whereNotNull('checked_in_at')->count(),
            'total' => $invitation->guests()->count(),
        ];
    }

    private function authorizeScan(User $user, Invitation $invitation): void
    {
        abort_unless(self::canScan($user, $invitation), 403);
    }
}
