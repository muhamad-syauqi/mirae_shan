<section id="gallery">
    <div class="eyebrow">Galeri</div>
    <h2 style="margin-top: 8px; font-size: 28px;">Momen Bahagia</h2>
    <div class="divider"></div>
    @if ($photos->count())
        <div class="gallery">@foreach ($photos as $p)<img src="{{ $p->url }}" alt="Foto {{ $loop->iteration }}" loading="lazy">@endforeach</div>
    @else
        <p class="muted">Foto akan segera ditambahkan.</p>
    @endif
</section>
