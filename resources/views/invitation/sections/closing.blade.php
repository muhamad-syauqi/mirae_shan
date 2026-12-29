<section id="closing" style="padding-bottom: 72px;">
    <p class="muted">{{ $config['closing']['text'] }}</p>
    <div class="divider"></div>
    <p class="muted" style="margin-bottom: 4px;">{{ $config['closing']['signature'] }}</p>
    <h2 style="font-size: 30px;">{{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}</h2>
    @if ($guest && $token)
        <div class="card" style="margin-top: 28px;">
            <b>QR Check-in Anda</b>
            <p class="muted" style="font-size: 13px; margin: 6px 0 14px;">Tunjukkan QR ini kepada petugas di lokasi acara.</p>
            <a class="btn" href="{{ route('qr.guest', $token) }}">Lihat QR Saya</a>
        </div>
    @endif
</section>
