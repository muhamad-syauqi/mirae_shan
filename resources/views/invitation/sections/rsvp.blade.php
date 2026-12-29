<section id="rsvp">
    <div class="eyebrow">RSVP</div>
    <h2 style="margin-top: 8px; font-size: 28px;">Konfirmasi Kehadiran</h2>
    <div class="divider"></div>
    @if (session('rsvp_ok'))<div class="ok">{{ session('rsvp_ok') }}</div>@endif
    <form method="POST" action="{{ $preview ? '#' : route('invitation.rsvp', $invitation->slug) }}" class="card" @if($preview) onsubmit="return false" @endif>
        @csrf
        @if ($token)<input type="hidden" name="to" value="{{ $token }}">@endif
        @if ($guest)
            <p style="margin: 0;">Halo, <b>{{ $guest->name }}</b>
            @if ($guest->rsvp)<br><span class="muted" style="font-size: 13px;">Jawaban Anda saat ini: {{ config('mirae.rsvp_status')[$guest->rsvp->status] }}</span>@endif</p>
        @else
            <label for="rsvp-name">Nama</label>
            <input id="rsvp-name" name="name" value="{{ old('name') }}" required>
            @error('name')<div class="err">{{ $message }}</div>@enderror
        @endif
        <label for="rsvp-status">Apakah Anda akan hadir?</label>
        <select id="rsvp-status" name="status" required>
            @foreach (config('mirae.rsvp_status') as $k => $l)<option value="{{ $k }}" @selected(($guest?->rsvp?->status ?? 'hadir') === $k)>{{ $l }}</option>@endforeach
        </select>
        <label for="rsvp-person">Jumlah tamu</label>
        <select id="rsvp-person" name="total_person">
            @for ($i = 1; $i <= ($config['rsvp']['max_person'] ?? 5); $i++)<option value="{{ $i }}" @selected(($guest?->rsvp?->total_person ?? 1) === $i)>{{ $i }} orang</option>@endfor
        </select>
        <div style="margin-top: 18px;"><button class="btn" @if($preview) disabled style="opacity:.6" @endif>Kirim Konfirmasi</button></div>
    </form>
</section>
