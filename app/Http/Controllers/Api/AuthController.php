<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Controllers\ScannerController;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** Tukar kode dari halaman scanner dengan token yang hanya berlaku untuk satu undangan. */
    public function pair(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:64']]);
        $pair = Cache::pull('pair:'.$data['code']);
        $user = $pair ? User::find($pair['user']) : null;
        $invitation = $pair ? Invitation::find($pair['invitation']) : null;

        if (! $user || ! $user->is_active || ! $invitation || ! ScannerController::canScan($user, $invitation)) {
            return response()->json(['message' => 'Kode sudah dipakai atau kedaluwarsa. Muat ulang halaman scanner.'], 422);
        }

        return response()->json([
            'token' => $user->createToken('mirae-scan', ['scan', 'invitation:'.$invitation->id], now()->addDays(180))->plainTextToken,
            'invitation' => ['id' => $invitation->id, 'title' => $invitation->title, 'wedding_date' => $invitation->wedding_date?->toDateString()],
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password) || ! $user->is_active || ! in_array($user->role, ['scanner', 'customer'], true)) {
            return response()->json(['message' => 'Email atau kata sandi salah.'], 422);
        }

        return response()->json([
            'token' => $user->createToken($data['device_name'] ?? 'woscan', ['scan'])->plainTextToken,
            'user' => ['id' => $user->id, 'name' => $user->name, 'role' => $user->role],
        ]);
    }

    public function me(Request $request)
    {
        $u = $request->user();

        return response()->json(['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'role' => $u->role]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }
}
