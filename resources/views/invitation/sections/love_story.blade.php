<section id="love_story">
    <div class="eyebrow">{{ $config['love_story']['heading'] }}</div>
    <h2 style="margin-top: 8px; font-size: 28px;">Perjalanan Kami</h2>
    <div class="divider"></div>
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
