<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ScannerController;
use App\Models\Invitation;
use App\Services\CheckInService;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function invitations(Request $request)
    {
        return response()->json(['data' => ScannerController::invitationsFor($request->user())->get()->map(fn ($i) => [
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
        $value = $request->validate(['value' => ['required', 'string', 'max:255']])['value'];

        $result = ScannerController::format($service->scan($invitation, $value, $request->user()), $invitation);

        return response()->json($result, $result['result'] === 'success' ? 200 : ($result['result'] === 'duplicate' ? 409 : 404));
    }

    private function authorizeScan(Request $request, Invitation $invitation): void
    {
        abort_unless($request->user()->tokenCan('scan') && ScannerController::canScan($request->user(), $invitation), 403);
    }
}
