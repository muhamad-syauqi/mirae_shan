@extends('layouts.base')
@section('title', 'Editor — '.$invitation->title)
@section('body')
@php
    $urls = [
        'update' => route('invitations.update', $invitation),
        'media' => route('invitations.media', $invitation),
        'mediaDelete' => route('invitations.media.destroy', [$invitation, '__ID__']),
    ];
    $sectionLabels = config('mirae.sections');
    $p = config('mirae_editor.'.($state['config']['theme']['variant'] ?? 'classic'), config('mirae_editor.classic'));
@endphp
<link href="https://fonts.googleapis.com/css2?{{ collect(config('mirae.fonts'))->map(fn ($f) => 'family='.str_replace(' ', '+', $f).':wght@400;600')->join('&') }}&display=swap" rel="stylesheet">
<div x-data="editor(@js($state), @js($urls))" class="flex h-dvh flex-col bg-slate-100" style="--t-bg: {{ $p['bg'] }}; --t-ink: {{ $p['ink'] }}">

    {{-- Bilah atas --}}
    <header class="flex flex-wrap items-center gap-3 border-b border-slate-200 bg-white px-4 py-2.5">
        <a href="{{ route('invitations.index') }}" class="text-sm text-slate-500 hover:text-gold-700">&larr; Undangan Saya</a>
        <div class="min-w-0 flex-1 truncate font-semibold text-slate-900">{{ $invitation->title }}
            <span class="ml-2 {{ $invitation->isPublished() ? 'badge-green' : 'badge-gray' }}">{{ $invitation->status_label }}</span>
        </div>
        <a :href="'{{ route('invitations.preview', $invitation) }}'" target="_blank" class="btn-outline btn-sm"><x-icon name="eye" class="h-4 w-4" /> Pratinjau</a>
        <button type="button" class="btn-outline btn-sm" @click="save()" :disabled="saving"><span x-text="saving ? 'Menyimpan...' : 'Simpan'"></span></button>
        @if ($invitation->isPublished())
            <form method="POST" action="{{ route('invitations.unpublish', $invitation) }}">@csrf @method('DELETE')<button class="btn-outline btn-sm">Jadikan Draft</button></form>
            <a href="{{ $invitation->public_url }}" target="_blank" class="btn-gold btn-sm">Buka Undangan</a>
        @else
            <button type="button" class="btn-gold btn-sm" @click="publish()">Publikasikan</button>
        @endif
        <form id="publish-form" method="POST" action="{{ route('invitations.publish', $invitation) }}" class="hidden">@csrf</form>
    </header>

    <div x-show="toast" x-cloak x-transition class="fixed left-1/2 top-16 z-50 -translate-x-1/2 rounded-lg px-4 py-2 text-sm font-medium text-white shadow-lg" :class="toastError ? 'bg-red-600' : 'bg-forest-900'" x-text="toast" role="status"></div>
    @if (session('success'))<div class="border-b border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="border-b border-red-200 bg-red-50 px-4 py-2 text-sm text-red-700">{{ session('error') }}</div>@endif

    <div class="grid min-h-0 flex-1 lg:grid-cols-[250px_1fr_400px]">

        {{-- Kiri: daftar section --}}
        <aside class="min-h-0 overflow-y-auto border-r border-slate-200 bg-white p-4 lg:block" :class="view === 'list' ? 'block' : 'hidden'">
            <button type="button" class="mb-4 w-full rounded-lg border px-3 py-2.5 text-left text-sm font-semibold" :style="active === 'design' && 'background: var(--t-bg); color: var(--t-ink); border-color: var(--t-ink)'" @click="go('design')">Tampilan &amp; musik</button>
            <h2 class="text-sm font-semibold text-slate-900">Susunan undangan</h2>
            <ul class="mt-3 space-y-1.5">
                <template x-for="(s, i) in config.sections" :key="s.key">
                    <li class="flex items-center gap-1.5 rounded-lg border px-2 py-2 text-sm"
                        :class="active === s.key ? '' : 'border-slate-200'" :style="active === s.key && 'background: var(--t-bg); border-color: var(--t-ink)'">
                        <button type="button" class="flex-1 truncate text-left" :class="s.enabled ? 'font-medium text-slate-800' : 'text-slate-400 line-through'"
                                @click="go(s.key)"
                                x-text="@js($sectionLabels)[s.key]"></button>
                        <button type="button" class="rounded p-1 text-slate-400 hover:bg-slate-100" @click="move(i, -1)" aria-label="Naik"><x-icon name="up" class="h-4 w-4" /></button>
                        <button type="button" class="rounded p-1 text-slate-400 hover:bg-slate-100" @click="move(i, 1)" aria-label="Turun"><x-icon name="down" class="h-4 w-4" /></button>
                        <button type="button" class="rounded p-1" :class="s.enabled ? 'text-gold-700' : 'text-slate-300'" @click="s.enabled = !s.enabled" :aria-label="s.enabled ? 'Sembunyikan' : 'Tampilkan'"><x-icon name="eye" class="h-4 w-4" /></button>
                    </li>
                </template>
            </ul>
        </aside>

        {{-- Tengah: pratinjau --}}
        <section class="min-h-0 items-center justify-center overflow-auto p-4 lg:flex" :class="view === 'preview' ? 'flex' : 'hidden'" style="background: var(--t-bg)">
            <div class="h-full max-h-[860px] w-full max-w-[390px] overflow-hidden rounded-[2rem] border-[8px] bg-white shadow-xl" style="border-color: var(--t-ink)">
                <iframe x-ref="preview" src="{{ route('invitations.preview', $invitation) }}" @load="scrollPreview()" class="h-full w-full" title="Pratinjau undangan"></iframe>
            </div>
        </section>

        {{-- Kanan: hanya pengaturan section yang dipilih --}}
        <aside class="min-h-0 flex-col border-l border-slate-200 bg-white lg:flex" :class="view === 'form' ? 'flex' : 'hidden'">
            <div class="border-b border-slate-200 px-4 py-3" style="background: var(--t-bg); color: var(--t-ink)">
                <h2 class="text-xl font-semibold" :style="`font-family: '${config.theme.font}', serif`" x-text="active === 'design' ? 'Tampilan & musik' : @js($sectionLabels)[active]"></h2>
                <p class="text-xs opacity-70">Template {{ $p['name'] }}</p>
            </div>
            <div class="flex-1 overflow-y-auto p-4 [&>div]:mb-4">
                <div x-show="['hero','about'].includes(active)" x-cloak class="space-y-4">
                    <fieldset class="space-y-3">
                        <div><label class="label">Judul undangan</label><input class="input" x-model="invitation.title"></div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><label class="label">Mempelai pria</label><input class="input" x-model="invitation.groom_name"></div>
                            <div><label class="label">Mempelai wanita</label><input class="input" x-model="invitation.bride_name"></div>
                        </div>
                        <div><label class="label">Orang tua pria</label><input class="input" x-model="invitation.groom_parents" placeholder="Bapak ... & Ibu ..."></div>
                        <div><label class="label">Orang tua wanita</label><input class="input" x-model="invitation.bride_parents" placeholder="Bapak ... & Ibu ..."></div>
                        <div><label class="label">Tanggal pernikahan</label><input type="date" class="input" x-model="invitation.wedding_date"></div>
                    </fieldset>
                </div>
                <div x-show="active === 'hero'" x-cloak class="space-y-4">
                    <div><label class="label">Judul</label><input class="input" x-model="config.hero.title"></div>
                    <div><label class="label">Kalimat pembuka</label><textarea rows="2" class="input" x-model="config.hero.tagline"></textarea></div>
                    <div>
                        <label class="label">Gambar latar hero</label>
                        <template x-if="backgroundUrl"><img :src="backgroundUrl" alt="" class="mb-2 h-32 w-full rounded-lg object-cover"></template>
                        <label class="btn-outline btn-sm cursor-pointer"><x-icon name="upload" class="h-4 w-4" /> Unggah gambar<input type="file" accept="image/*" class="hidden" @change="upload('background', $event)"></label>
                        <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WebP. Maks. 10 MB.</p>
                    </div>
                </div>
                <div x-show="active === 'about'" x-cloak class="space-y-4">
                    <div><label class="label">Judul section</label><input class="input" maxlength="60" x-model="config.headings.about" placeholder="{{ $p['headings']['about'] }}"></div>
                    <div><label class="label">Kata pengantar</label><textarea rows="3" class="input" x-model="config.about.text"></textarea></div>
                    <div><label class="label">Tentang mempelai pria</label><textarea rows="2" class="input" x-model="config.about.groom_bio"></textarea></div>
                    <div><label class="label">Tentang mempelai wanita</label><textarea rows="2" class="input" x-model="config.about.bride_bio"></textarea></div>
                    <p class="text-xs text-slate-500">Template {{ $p['name'] }} menampilkan {{ $p['portraits'] }} foto pertama dari Galeri di section ini.</p>
                </div>
                <div x-show="active === 'love_story'" x-cloak class="space-y-4">
                    <div><label class="label">Judul section</label><input class="input" maxlength="60" x-model="config.headings.love_story" placeholder="{{ $p['headings']['love_story'] }}"></div>
                    <div><label class="label">Subjudul cerita</label><input class="input" x-model="config.love_story.heading"></div>
                    <div><label class="label">Pengantar</label><input class="input" x-model="config.love_story.intro"></div>
                    <template x-for="(item, i) in config.love_story.items" :key="i">
                        <div class="space-y-2 rounded-lg border border-slate-200 p-3">
                            <div class="flex gap-2"><input class="input w-24" placeholder="Tahun" x-model="item.date"><input class="input" placeholder="Judul cerita" x-model="item.title"></div>
                            <textarea rows="2" class="input" placeholder="Ceritakan momen ini" x-model="item.text"></textarea>
                            <button type="button" class="text-xs text-red-600 hover:underline" @click="config.love_story.items.splice(i, 1)">Hapus</button>
                        </div>
                    </template>
                    <button type="button" class="btn-outline btn-sm" @click="addStory()"><x-icon name="plus" class="h-3.5 w-3.5" /> Tambah cerita</button>
                </div>
                <div x-show="active === 'event'" x-cloak class="space-y-4">
                    <div><label class="label">Judul section</label><input class="input" maxlength="60" x-model="config.headings.event" placeholder="{{ $p['headings']['event'] }}"></div>
                </div>
                <div x-show="['event','countdown','location'].includes(active)" x-cloak class="space-y-4">
                    <template x-for="(e, i) in events" :key="i">
                        <div class="space-y-2 rounded-lg border border-slate-200 p-3">
                            <div class="grid grid-cols-2 gap-2">
                                <select class="input" x-model="e.type">@foreach (config('mirae.event_types') as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select>
                                <input class="input" placeholder="Nama acara" x-model="e.name">
                            </div>
                            <input type="date" class="input" x-model="e.event_date">
                            <div class="grid grid-cols-2 gap-2"><div><label class="label">Mulai</label><input type="time" class="input" x-model="e.start_time"></div><div><label class="label">Selesai</label><input type="time" class="input" x-model="e.end_time"></div></div>
                            <input class="input" placeholder="Nama tempat" x-model="e.venue_name">
                            <textarea rows="2" class="input" placeholder="Alamat" x-model="e.address"></textarea>
                            <input class="input" placeholder="Tautan Google Maps (https://...)" x-model="e.maps_url">
                            <button type="button" class="text-xs text-red-600 hover:underline" @click="events.splice(i, 1)">Hapus acara</button>
                        </div>
                    </template>
                    <button type="button" class="btn-outline btn-sm" @click="addEvent()" :disabled="events.length >= 4"><x-icon name="plus" class="h-3.5 w-3.5" /> Tambah acara</button>
                </div>
                <div x-show="active === 'gallery'" x-cloak class="space-y-4">
                    <div><label class="label">Judul section</label><input class="input" maxlength="60" x-model="config.headings.gallery" placeholder="{{ $p['headings']['gallery'] }}"></div>
                    <p class="text-xs text-slate-500">{{ $p['gallery_hint'] }}</p>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="p in photos" :key="p.id">
                            <div class="group relative"><img :src="p.url" alt="" class="h-20 w-full rounded-lg object-cover">
                                <button type="button" class="absolute right-1 top-1 rounded-full bg-black/60 p-1 text-white opacity-0 group-hover:opacity-100" @click="removeMedia(p.id, 'photo')" aria-label="Hapus foto"><x-icon name="x" class="h-3 w-3" /></button></div>
                        </template>
                    </div>
                    <label class="btn-outline btn-sm cursor-pointer"><x-icon name="upload" class="h-4 w-4" /> Tambah foto<input type="file" accept="image/*" class="hidden" @change="upload('photo', $event)"></label>
                </div>
                <div x-show="active === 'rsvp'" x-cloak class="space-y-4">
                    <div><label class="label">Maks. tamu per konfirmasi</label><input type="number" min="1" max="10" class="input" x-model.number="config.rsvp.max_person"></div>
                </div>
                <div x-show="active === 'guestbook'" x-cloak>
                    <p class="text-sm text-slate-500">Ucapan dari tamu muncul otomatis. Atur urutan atau sembunyikan section ini dari daftar Susunan.</p>
                </div>
                <div x-show="active === 'closing'" x-cloak class="space-y-4">
                    <div><label class="label">Kalimat penutup</label><textarea rows="3" class="input" x-model="config.closing.text"></textarea></div>
                    <div><label class="label">Tanda tangan</label><input class="input" x-model="config.closing.signature"></div>
                </div>
                <div x-show="active === 'design'" x-cloak class="space-y-4">
                    <div>
                        <label class="label">Warna tema</label>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach ($p['swatches'] as $c)
                                <button type="button" class="h-8 w-8 rounded-full border-2 transition" style="background: {{ $c }}" :class="config.theme.color.toLowerCase() === '{{ strtolower($c) }}' ? 'border-slate-900 scale-110' : 'border-white shadow'" @click="config.theme.color = '{{ $c }}'" aria-label="Warna {{ $c }}"></button>
                            @endforeach
                            <input type="color" class="h-8 w-10 cursor-pointer rounded border border-slate-300" x-model="config.theme.color" aria-label="Warna kustom">
                        </div>
                    </div>
                    <div>
                        <label class="label">Font judul</label>
                        <select class="input" x-model="config.theme.font">
                            @foreach (array_unique(array_merge($p['fonts'], config('mirae.fonts'))) as $f)<option>{{ $f }}</option>@endforeach
                        </select>
                    </div>
                    <template x-if="music"><div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm"><span class="truncate" x-text="music.caption"></span><button type="button" class="text-xs text-red-600" @click="removeMedia(music.id, 'music')">Hapus</button></div></template>
                    <label class="btn-outline btn-sm cursor-pointer"><x-icon name="upload" class="h-4 w-4" /> Unggah musik<input type="file" accept="audio/*" class="hidden" @change="upload('music', $event)"></label>
                </div>
            </div>
            <div class="border-t border-slate-200 p-3"><button type="button" class="btn-dark w-full" @click="save()" :disabled="saving" x-text="saving ? 'Menyimpan...' : (dirty ? 'Simpan perubahan' : 'Tersimpan')"></button></div>
        </aside>
    </div>
    <nav class="grid grid-cols-3 border-t border-slate-200 bg-white text-sm font-semibold lg:hidden">
        <template x-for="v in [['list','Susunan'],['form','Isi'],['preview','Pratinjau']]" :key="v[0]">
            <button type="button" class="py-3" :class="view === v[0] ? 'text-slate-900 bg-slate-100' : 'text-slate-500'" @click="view = v[0]" x-text="v[1]"></button>
        </template>
    </nav>
</div>
@endsection