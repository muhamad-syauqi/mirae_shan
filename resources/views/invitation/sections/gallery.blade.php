<section id="gallery">
    <div class="eyebrow">Galeri</div>
    <h2 class="section-title">{{ ($config['headings']['gallery'] ?? '') ?: config('mirae_editor.'.($config['theme']['variant'] ?? 'classic').'.headings.gallery', 'Momen Bahagia') }}</h2>
    <div class="divider"></div>
    @if ($photos->count())
        <div class="gallery">@foreach ($photos as $p)<img src="{{ $p->url }}" alt="Foto {{ $loop->iteration }}" loading="lazy">@endforeach</div>
    @else
        <p class="muted">Foto akan segera ditambahkan.</p>
    @endif
</section>
