<section id="about">
    <h2 class="section-title">{{ ($config['headings']['about'] ?? '') ?: config('mirae_editor.'.($config['theme']['variant'] ?? 'classic').'.headings.about', 'Bismillah') }}</h2>
    <div class="divider"></div>
    <p class="muted">{{ $config['about']['text'] }}</p>
    @if ($photos->count())<div class="duo">@foreach ($photos->take(2) as $p)<img src="{{ $p->url }}" alt="Foto mempelai" loading="lazy">@endforeach</div>@endif
    <div style="display: grid; gap: 14px; margin-top: 24px;">
        <div class="card">
            <h3 style="font-size: 22px;">{{ $invitation->groom_name }}</h3>
            @if ($invitation->groom_parents)<p class="muted" style="font-size: 13px;">Putra dari {{ $invitation->groom_parents }}</p>@endif
            @if ($config['about']['groom_bio'])<p style="font-size: 14px;">{{ $config['about']['groom_bio'] }}</p>@endif
        </div>
        <div class="card">
            <h3 style="font-size: 22px;">{{ $invitation->bride_name }}</h3>
            @if ($invitation->bride_parents)<p class="muted" style="font-size: 13px;">Putri dari {{ $invitation->bride_parents }}</p>@endif
            @if ($config['about']['bride_bio'])<p style="font-size: 14px;">{{ $config['about']['bride_bio'] }}</p>@endif
        </div>
    </div>
</section>
