<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ScannerController;
use App\Models\Invitation;
use App\Services\CheckInService;
use Illuminate\Http\Request;
USE Illuminate\Support\Carbon;

class ScanController extends Controller
{
    public function invitations(Request $request)
    {
        return response()->json(['data' => ScannerController::invitationsFor($request->user())->get()->filter(fn ($i) => $this->tokenAllows($request, $i))->values()->map(fn ($i) => [
            'id' => $i->id, 'title' => $i->title, 'slug' => $i->slug,
            'wedding_date' => $i->wedding_date?->toDateString(),
        ])]);
    }

    /** Daftar tamu + token QR untuk sinkronisasi ke aplikasi scanner (mode offline). */
    public function guests(Request $request, Invitation $invitation)
    {
        $this->authorizeScan($request, $invitation);

        $guests = $invitation->guests()->with('qr')->orderBy('id')->get()->map(fn ($g) => [
            'id' => $g->id, 'code' => $g->guest_code, 'name' => $g->name,
            'group' => $g->group, 'tier' => $g->tier, 'table' => $g->table_number,
            'token' => $g->qr?->is_active ? $g->qr->token : null,
            'checked_in_at' => $g->checked_in_at?->toIso8601String(),
        ]);

        return response()->json(['data' => $guests, 'synced_at' => now()->toIso8601String()]);
    }

    public function scan(Request $request, Invitation $invitation, CheckInService $service)
    {
        $this->authorizeScan($request, $invitation);
        $data = $request->validate([
            'value' => ['required', 'string', 'max:255'],
            'scanned_at' => ['nullable', 'date'],
        ]);

        // Jam dari HP hanya dipakai bila wajar (maks. 48 jam lalu, tidak di masa depan).
        $at = isset($data['scanned_at']) ? Carbon::parse($data['scanned_at'])->setTimezone(config('app.timezone')) : null;
        if ($at && ($at->isFuture() || $at->lt(now()->subHours(48)))) {
            $at = null;
        }

         $result = ScannerController::format($service->scan($invitation, $data['value'], $request->user(), $at), $invitation);

        return response()->json($result, $result['result'] === 'success' ? 200 : ($result['result'] === 'duplicate' ? 409 : 404));
    }

    /** Token hasil pairing dibatasi ke satu undangan. */
    private function tokenAllows(Request $request, Invitation $invitation): bool
    {
        $limits = array_filter($request->user()->currentAccessToken()->abilities ?? [], fn ($a) => str_starts_with($a, 'invitation:'));

        return ! $limits || in_array('invitation:'.$invitation->id, $limits, true);
    }

    private function authorizeScan(Request $request, Invitation $invitation): void
    {
        abort_unless($request->user()->tokenCan('scan') && $this->tokenAllows($request, $invitation) && ScannerController::canScan($request->user(), $invitation), 403);
    }
}
