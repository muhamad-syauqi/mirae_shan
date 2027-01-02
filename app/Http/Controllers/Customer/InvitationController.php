<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use App\Models\InvitationGallery;
use App\Models\Template;
use App\Services\InvitationConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    public function index()
    {
        $invitations = Invitation::with(['template', 'package'])->withCount('guests')
            ->where('user_id', auth()->id())->latest()->get();

        return view('customer.invitations.index', compact('invitations'));
    }

    public function create(Request $request)
    {
        return view('customer.invitations.create', [
            'templates' => Template::where('is_active', true)->orderBy('id')->get(),
            'selected' => $request->query('template'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'template_id' => ['required', Rule::exists('templates', 'id')->where('is_active', true)],
            'groom_name' => ['required', 'string', 'max:100'],
            'bride_name' => ['required', 'string', 'max:100'],
            'wedding_date' => ['nullable', 'date'],
        ]);

        $invitation = Invitation::create($data + [
            'user_id' => auth()->id(),
            'title' => $data['groom_name'].' & '.$data['bride_name'],
            'slug' => Invitation::uniqueSlug($data['groom_name'], $data['bride_name']),
            'status' => 'draft',
        ]);
        $invitation->ensureContent();

        if ($invitation->wedding_date) {
            $invitation->events()->create([
                'type' => 'akad', 'name' => 'Akad Nikah', 'event_date' => $invitation->wedding_date,
                'start_time' => '08:00', 'venue_name' => 'Lokasi akad',
            ]);
            $invitation->events()->create([
                'type' => 'resepsi', 'name' => 'Resepsi', 'event_date' => $invitation->wedding_date,
                'start_time' => '11:00', 'venue_name' => 'Lokasi resepsi',
            ]);
        }

        session(['current_invitation' => $invitation->id]);

        return redirect()->route('invitations.editor', $invitation)->with('success', 'Undangan dibuat. Silakan lengkapi isinya.');
    }

    public function editor(Invitation $invitation)
    {
        $this->own($invitation)->load(['template', 'events', 'galleries']);
        $invitation->ensureContent();
        session(['current_invitation' => $invitation->id]);

        $config = $invitation->config;
        $state = [
            'invitation' => $invitation->only(['title', 'groom_name', 'bride_name', 'groom_parents', 'bride_parents']) + [
                'wedding_date' => $invitation->wedding_date?->format('Y-m-d'),
            ],
            'config' => $config,
            'events' => $invitation->events->map(fn ($e) => [
                'id' => $e->id, 'type' => $e->type, 'name' => $e->name,
                'event_date' => $e->event_date->format('Y-m-d'),
                'start_time' => substr($e->start_time, 0, 5),
                'end_time' => $e->end_time ? substr($e->end_time, 0, 5) : '',
                'venue_name' => $e->venue_name, 'address' => $e->address ?? '', 'maps_url' => $e->maps_url ?? '',
            ])->values(),
            'photos' => $invitation->galleries->where('type', 'photo')->map(fn ($g) => ['id' => $g->id, 'url' => $g->url])->values(),
            'music' => optional($invitation->galleries->firstWhere('type', 'music'))->only(['id', 'caption']),
            'backgroundUrl' => $config['theme']['background'] ? Storage::disk('public')->url($config['theme']['background']) : null,
        ];

        return view('customer.invitations.editor', compact('invitation', 'state'));
    }

    public function update(Request $request, Invitation $invitation)
    {
        $this->own($invitation);
        $sections = array_keys(config('mirae.sections'));

        $data = $request->validate([
            'invitation.title' => ['required', 'string', 'max:150'],
            'invitation.groom_name' => ['required', 'string', 'max:100'],
            'invitation.bride_name' => ['required', 'string', 'max:100'],
            'invitation.groom_parents' => ['nullable', 'string', 'max:200'],
            'invitation.bride_parents' => ['nullable', 'string', 'max:200'],
            'invitation.wedding_date' => ['nullable', 'date'],
            'config.theme.color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'config.theme.font' => ['required', Rule::in(config('mirae.fonts'))],
            'config.headings.about' => ['nullable', 'string', 'max:60'],
            'config.headings.love_story' => ['nullable', 'string', 'max:60'],
            'config.headings.event' => ['nullable', 'string', 'max:60'],
            'config.headings.gallery' => ['nullable', 'string', 'max:60'],
            'config.hero.title' => ['nullable', 'string', 'max:60'],
            'config.hero.tagline' => ['nullable', 'string', 'max:160'],
            'config.about.text' => ['nullable', 'string', 'max:1000'],
            'config.about.groom_bio' => ['nullable', 'string', 'max:500'],
            'config.about.bride_bio' => ['nullable', 'string', 'max:500'],
            'config.love_story.heading' => ['nullable', 'string', 'max:60'],
            'config.love_story.intro' => ['nullable', 'string', 'max:200'],
            'config.love_story.items' => ['nullable', 'array', 'max:8'],
            'config.love_story.items.*.date' => ['nullable', 'string', 'max:40'],
            'config.love_story.items.*.title' => ['required', 'string', 'max:80'],
            'config.love_story.items.*.text' => ['nullable', 'string', 'max:400'],
            'config.closing.text' => ['nullable', 'string', 'max:500'],
            'config.closing.signature' => ['nullable', 'string', 'max:100'],
            'config.rsvp.max_person' => ['nullable', 'integer', 'min:1', 'max:10'],
            'config.sections' => ['required', 'array'],
            'config.sections.*.key' => ['required', Rule::in($sections)],
            'config.sections.*.enabled' => ['required', 'boolean'],
            'events' => ['nullable', 'array', 'max:4'],
            'events.*.id' => ['nullable', 'integer'],
            'events.*.type' => ['required', Rule::in(array_keys(config('mirae.event_types')))],
            'events.*.name' => ['required', 'string', 'max:100'],
            'events.*.event_date' => ['required', 'date'],
            'events.*.start_time' => ['required', 'date_format:H:i'],
            'events.*.end_time' => ['nullable', 'date_format:H:i'],
            'events.*.venue_name' => ['required', 'string', 'max:150'],
            'events.*.address' => ['nullable', 'string', 'max:500'],
            'events.*.maps_url' => ['nullable', 'url', 'max:500'],
        ], [], [
            'config.love_story.items.*.title' => 'judul cerita',
            'events.*.venue_name' => 'nama tempat',
            'events.*.name' => 'nama acara',
            'events.*.maps_url' => 'tautan peta',
        ]);

        $inv = $data['invitation'];
        $invitation->update([
            'title' => $inv['title'],
            'groom_name' => $inv['groom_name'],
            'bride_name' => $inv['bride_name'],
            'groom_parents' => $inv['groom_parents'] ?? null,
            'bride_parents' => $inv['bride_parents'] ?? null,
            'wedding_date' => $inv['wedding_date'] ?? null,
        ]);

        // Pertahankan background yang diunggah lewat endpoint media.
        $current = $invitation->ensureContent()->config ?? [];
        $config = $data['config'];
        $config['theme']['background'] = $current['theme']['background'] ?? $invitation->template?->default_config['theme']['background'] ?? null;
        $config['theme']['variant'] = $invitation->config['theme']['variant'] ?? 'classic';
        $config['sections'] = InvitationConfig::normalizeSections($config['sections']);
        $config['love_story']['items'] = array_values($config['love_story']['items'] ?? []);
        $invitation->content->update(['config' => $config]);

        $this->syncEvents($invitation, $data['events'] ?? []);

        return response()->json([
            'ok' => true,
            'message' => 'Perubahan disimpan.',
            'events' => $invitation->events()->get()->map(fn ($e) => ['id' => $e->id])->values(),
        ]);
    }

    private function syncEvents(Invitation $invitation, array $events): void
    {
        $keep = [];
        foreach ($events as $row) {
            $payload = [
                'type' => $row['type'], 'name' => $row['name'], 'event_date' => $row['event_date'],
                'start_time' => $row['start_time'], 'end_time' => $row['end_time'] ?? null ?: null,
                'venue_name' => $row['venue_name'], 'address' => $row['address'] ?? null, 'maps_url' => $row['maps_url'] ?? null,
            ];
            $existing = ! empty($row['id']) ? $invitation->events()->whereKey($row['id'])->first() : null;
            if ($existing) {
                $existing->update($payload);
                $keep[] = $existing->id;
            } else {
                $keep[] = $invitation->events()->create($payload)->id;
            }
        }
        InvitationEvent::where('invitation_id', $invitation->id)->whereNotIn('id', $keep)->delete();
    }

    public function media(Request $request, Invitation $invitation)
    {
        $this->own($invitation);
        $request->validate([
            'type' => ['required', 'in:background,photo,music'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $type = $request->input('type');
        $request->validate(['file' => $type === 'music' ? ['mimes:mp3,m4a,wav,ogg'] : ['image', 'mimes:jpg,jpeg,png,webp']]);

        $path = $request->file('file')->store("invitations/{$invitation->id}", 'public');

        if ($type === 'background') {
            $content = $invitation->ensureContent();
            $config = $content->config ?? [];
            if (! empty($config['theme']['background'])) {
                Storage::disk('public')->delete($config['theme']['background']);
            }
            $config['theme']['background'] = $path;
            $content->update(['config' => $config]);

            return response()->json(['ok' => true, 'url' => Storage::disk('public')->url($path)]);
        }

        if ($type === 'music') {
            foreach ($invitation->galleries()->where('type', 'music')->get() as $old) {
                Storage::disk('public')->delete($old->file_path);
                $old->delete();
            }
        } elseif ($invitation->galleries()->where('type', 'photo')->count() >= 12) {
            Storage::disk('public')->delete($path);

            return response()->json(['message' => 'Maksimal 12 foto galeri.'], 422);
        }

        $g = $invitation->galleries()->create([
            'type' => $type, 'file_path' => $path,
            'caption' => $type === 'music' ? $request->file('file')->getClientOriginalName() : null,
            'sort_order' => ($invitation->galleries()->max('sort_order') ?? 0) + 1,
        ]);

        return response()->json(['ok' => true, 'id' => $g->id, 'url' => $g->url, 'caption' => $g->caption]);
    }

    public function destroyMedia(Invitation $invitation, InvitationGallery $gallery)
    {
        $this->own($invitation);
        abort_unless($gallery->invitation_id === $invitation->id, 404);
        Storage::disk('public')->delete($gallery->file_path);
        $gallery->delete();

        return response()->json(['ok' => true]);
    }

    public function publish(Invitation $invitation)
    {
        $this->own($invitation);

        if (! $invitation->package_id) {
            return redirect()->route('invitations.package', $invitation)
                ->with('error', 'Pilih paket terlebih dahulu sebelum mempublikasikan undangan.');
        }

        $invitation->update(['status' => 'published', 'published_at' => $invitation->published_at ?? now()]);

        return back()->with('success', 'Undangan dipublikasikan: '.$invitation->public_url);
    }

    public function unpublish(Invitation $invitation)
    {
        $this->own($invitation)->update(['status' => 'draft']);

        return back()->with('success', 'Undangan dikembalikan ke draft.');
    }

    public function destroy(Invitation $invitation)
    {
        $this->own($invitation);
        Storage::disk('public')->deleteDirectory("invitations/{$invitation->id}");
        $invitation->delete();

        return redirect()->route('invitations.index')->with('success', 'Undangan dihapus.');
    }
}
