<section id="love_story">
    <h2 class="section-title">{{ ($config['headings']['about'] ?? '') ?: config('mirae_editor.'.($config['theme']['variant'] ?? 'classic').'.headings.about', 'Bismillah') }}</h2>
    <div class="divider"></div>
    <p class="muted">{{ $config['love_story']['heading'] }}</p>
    <p class="muted">{{ $config['love_story']['intro'] }}</p>
    @if (count($config['love_story']['items']))
        <div class="timeline">
            @foreach ($config['love_story']['items'] as $item)
                <div class="item">
                    <div class="eyebrow" style="letter-spacing: .15em;">{{ $item['date'] ?? '' }}</div>
                    <h3 style="font-size: 19px;">{{ $item['title'] ?? '' }}</h3>
                    <p class="muted" style="font-size: 14px; margin: 4px 0 0;">{{ $item['text'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    @endif
</section>
