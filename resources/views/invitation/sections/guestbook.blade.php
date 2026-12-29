<section id="guestbook">
    <div class="eyebrow">Buku Tamu</div>
    <h2 style="margin-top: 8px; font-size: 28px;">Ucapan & Doa</h2>
    <div class="divider"></div>
    @if (session('wish_ok'))<div class="ok">{{ session('wish_ok') }}</div>@endif
    <form method="POST" action="{{ $preview ? '#' : route('invitation.wish', $invitation->slug) }}" class="card" @if($preview) onsubmit="return false" @endif>
        @csrf
        @if ($token)<input type="hidden" name="to" value="{{ $token }}">@endif
        @unless ($guest)
            <label for="wish-name">Nama</label><input id="wish-name" name="sender_name" value="{{ old('sender_name') }}" required>
            @error('sender_name')<div class="err">{{ $message }}</div>@enderror
        @endunless
        <label for="wish-msg">Ucapan</label>
        <textarea id="wish-msg" name="message" rows="3" maxlength="500" required>{{ old('message') }}</textarea>
        @error('message')<div class="err">{{ $message }}</div>@enderror
        <div style="margin-top: 16px;"><button class="btn" @if($preview) disabled style="opacity:.6" @endif>Kirim Ucapan</button></div>
    </form>
    <div style="margin-top: 20px;">
        @foreach ($wishes as $w)
            <div class="wish"><b>{{ $w->sender_name }}</b><p style="margin: 4px 0 0; font-size: 14px;">{{ $w->message }}</p></div>
        @endforeach
    </div>
</section>
