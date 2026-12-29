<section id="location">
    <div class="eyebrow">Lokasi</div>
    <h2 style="margin-top: 8px; font-size: 28px;">Peta Lokasi</h2>
    <div class="divider"></div>
    <div style="display: grid; gap: 12px;">
        @foreach ($events as $e)
            <div class="card">
                <b>{{ $e->name }}</b><br><span class="muted" style="font-size: 14px;">{{ $e->venue_name }}</span>
                @if ($e->maps_url)<div style="margin-top: 12px;"><a class="btn outline" href="{{ $e->maps_url }}" target="_blank" rel="noopener">Buka di Google Maps</a></div>@endif
            </div>
        @endforeach
    </div>
</section>
