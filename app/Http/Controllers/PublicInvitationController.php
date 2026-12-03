<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;

class PublicInvitationController extends Controller
{
    public function show(Request $r, string $slug)
    {
        $inv = Invitation::where('slug', $slug)->firstOrFail();
        $guest = null;
        $code = strtoupper(trim((string) $r->query('kode')));
        if ($code !== '') {
            $guest = $inv->guests()->where('code', $code)->first();
        }
        // ?to=Nama : tautan umum untuk grup (tanpa QR)
        $to = trim(mb_substr((string) $r->query('to'), 0, 80));
        $displayName = $guest ? $guest->name : ($to !== '' ? $to : null);
        $qrText = $guest ? $inv->qrUrl($guest) : null;
        $wishes = $inv->rsvps()->whereNotNull('message')->where('message', '!=', '')->latest()->limit(30)->get();
        return view('public.invitation', compact('inv', 'guest', 'displayName', 'qrText', 'wishes'));
    }

    /** Pengunjung mengirim konfirmasi kehadiran dan ucapan (tanpa login). */
    public function rsvp(Request $r, string $slug)
    {
        $inv = Invitation::where('slug', $slug)->firstOrFail();
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'attendance' => 'required|in:hadir,tidak,ragu',
            'pax' => 'nullable|integer|min:1|max:10',
            'message' => 'nullable|string|max:500',
            'kode' => 'nullable|string|max:20',
        ]);
        $guest = null;
        $code = strtoupper(trim((string) ($d['kode'] ?? '')));
        if ($code !== '') {
            $guest = $inv->guests()->where('code', $code)->first();
        }
        $inv->rsvps()->create([
            'guest_id' => $guest?->id,
            'name' => $d['name'],
            'attendance' => $d['attendance'],
            'pax' => $d['pax'] ?? 1,
            'message' => $d['message'] ?? null,
        ]);
        $to = $inv->baseUrl() . ($guest ? '?kode=' . rawurlencode($guest->code) : '') . '#ucapan';
        return redirect()->to($to)->with('ok', 'Terima kasih, konfirmasi Anda sudah kami terima.');
    }
}