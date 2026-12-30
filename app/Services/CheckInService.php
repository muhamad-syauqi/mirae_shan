<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\GuestQrCode;
use App\Models\Invitation;
use App\Models\ScanLog;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CheckInService
{
    /**
     * Proses hasil scan. QR berlaku satu kali: scan kedua dicatat sebagai duplicate.
     *
     * @return array{result:string,message:string,guest:?Guest}
     */
    public function scan(Invitation $invitation, string $value, User $by, ?Carbon $at = null): array
    {
        $value = $this->normalize($value);

        return DB::transaction(function () use ($invitation, $value, $by, $at) {
            $guest = $this->findGuest($invitation, $value);

            if (! $guest) {
                $this->log($invitation, null, $by, $value, 'invalid');

                return ['result' => 'invalid', 'message' => 'QR tidak dikenal atau tidak aktif.', 'guest' => null];
            }

            // Kunci baris tamu agar dua scan bersamaan tidak keduanya sukses.
            $guest = Guest::whereKey($guest->id)->lockForUpdate()->first();

            if ($guest->checked_in_at) {
                $this->log($invitation, $guest, $by, $value, 'duplicate');

                return [
                    'result' => 'duplicate',
                    'message' => 'QR sudah dipakai check-in pukul '.$guest->checked_in_at->format('H.i').'.',
                    'guest' => $guest,
                ];
            }

            $guest->forceFill(['checked_in_at' => $at ?? now()])->save();
            $this->log($invitation, $guest, $by, $value, 'success');

            return ['result' => 'success', 'message' => 'Check-in berhasil.', 'guest' => $guest];
        });
    }

    /** Terima token mentah, URL yang berakhir dengan token, atau kode tamu. */
    private function normalize(string $value): string
    {
        $value = trim($value);
        if (str_contains($value, '/')) {
            $value = basename(parse_url($value, PHP_URL_PATH) ?: $value);
        }

        return $value;
    }

    private function findGuest(Invitation $invitation, string $value): ?Guest
    {
        if ($value === '') {
            return null;
        }

        $qr = GuestQrCode::where('token', $value)->where('is_active', true)
            ->whereHas('guest', fn ($q) => $q->where('invitation_id', $invitation->id))
            ->with('guest')->first();

        if ($qr) {
            return $qr->guest;
        }

        // Input manual oleh petugas memakai kode tamu, mis. TS-001.
        return Guest::where('invitation_id', $invitation->id)->where('guest_code', $value)
            ->whereHas('qr', fn ($q) => $q->where('is_active', true))->first();
    }

    private function log(Invitation $invitation, ?Guest $guest, User $by, string $value, string $result): void
    {
        ScanLog::create([
            'invitation_id' => $invitation->id,
            'guest_id' => $guest?->id,
            'scanned_by' => $by->id,
            'scanned_value' => mb_substr($value, 0, 255),
            'result' => $result,
            'scanned_at' => now(),
        ]);
    }
}
