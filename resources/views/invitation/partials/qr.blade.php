@php
    $payload = $guest?->qr?->payload ?? ($preview ? 'CONTOH-QR-MIRAE' : null);
@endphp
<section id="qr">
    <div class="eyebrow">QR Check-in</div>
    <div class="divider"></div>
    <div class="card qr-card">
        @if ($payload)
            <div class="qr-box">{!! \App\Services\QrService::svg($payload, 220) !!}</div>
            <p><b>{{ $guest?->name ?? 'Contoh Tamu' }}</b></p>
            <p class="muted">Tunjukkan kode ini kepada petugas di lokasi acara.</p>
        @else
            <p class="muted">QR tampil jika undangan dibuka lewat link pribadi tamu.</p>
        @endif
    </div>
</section>