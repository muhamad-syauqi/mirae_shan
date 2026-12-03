<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    private function rules(): array
    {
        return [
            'groom' => 'required|string|max:80',
            'bride' => 'required|string|max:80',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable|string|max:40',
            'venue' => 'nullable|string|max:150',
            'address' => 'nullable|string|max:500',
            'maps_url' => 'nullable|url:http,https|max:500',
            'opening' => 'nullable|string|max:600',
            'message' => 'nullable|string|max:1000',
            'primary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'font' => 'required|in:serif,script,sans',
            'theme' => 'nullable|string|max:40',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function own(Invitation $inv): Invitation
    {
        abort_unless((int) $inv->user_id === (int) Auth::id(), 404);
        return $inv;
    }

    private function slug(string $a, string $b): string
    {
        $base = Str::slug("$a-$b") ?: 'undangan';
        $s = $base;
        $i = 2;
        while (Invitation::where('slug', $s)->exists()) {
            $s = $base . '-' . $i++;
        }
        return $s;
    }

    public function index(Request $r)
    {
        $s = trim((string) $r->query('q'));
        $items = Invitation::where('user_id', Auth::id())->withCount('guests')
            ->when($s !== '', fn ($q) => $q->where(fn ($w) => $w->where('groom', 'like', "%$s%")->orWhere('bride', 'like', "%$s%")))
            ->latest()->get();
        return view('invitations.index', compact('items', 's'));
    }

    public function create()
    {
        return view('invitations.create');
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules());
        unset($d['cover']);
        if ($r->hasFile('cover')) {
            $d['cover'] = $r->file('cover')->store('covers', 'public');
        }
        $d['user_id'] = Auth::id();
        $d['slug'] = $this->slug($d['groom'], $d['bride']);
        $inv = Invitation::create($d);
        return redirect()->route('invitations.show', $inv)->with('ok', 'Undangan dibuat. Sekarang tambahkan tamu.');
    }

    /** Halaman Tamu Undangan */
    public function show(Invitation $invitation)
    {
        $inv = $this->own($invitation);
        $guests = $inv->guests()->with('rsvp')->orderBy('code')->get();
        $rsvps = $inv->rsvps()->get();
        return view('invitations.show', compact('inv', 'guests', 'rsvps'));
    }

    public function edit(Invitation $invitation)
    {
        return view('invitations.edit', ['inv' => $this->own($invitation)]);
    }

    public function update(Request $r, Invitation $invitation)
    {
        $inv = $this->own($invitation);
        $d = $r->validate($this->rules());
        unset($d['cover']);
        if ($r->hasFile('cover')) {
            if ($inv->cover) {
                Storage::disk('public')->delete($inv->cover);
            }
            $d['cover'] = $r->file('cover')->store('covers', 'public');
        }
        $inv->update($d);
        return redirect()->route('invitations.show', $inv)->with('ok', 'Desain undangan disimpan.');
    }

    public function template(Request $r, Invitation $invitation)
    {
        $inv = $this->own($invitation);
        $d = $r->validate(['wa_template' => 'required|string|max:1500']);
        $inv->update($d);
        return back()->with('ok', 'Template pesan disimpan.');
    }

    public function destroy(Invitation $invitation)
    {
        $inv = $this->own($invitation);
        if ($inv->cover) {
            Storage::disk('public')->delete($inv->cover);
        }
        $inv->delete();
        return redirect()->route('invitations.index')->with('ok', 'Undangan dihapus.');
    }
}