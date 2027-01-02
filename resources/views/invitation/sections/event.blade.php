<section id="event">
    <div class="eyebrow">Save The Date</div>
    <h2 class="section-title">{{ ($config['headings']['event'] ?? '') ?: config('mirae_editor.'.($config['theme']['variant'] ?? 'classic').'.headings.event', 'Detail Acara') }}</h2>
    <div class="divider"></div>
    <div style="display: grid; gap: 14px; margin-top: 20px;">
        @forelse ($events as $e)
            <div class="card event-card">
                <h3 style="font-size: 22px;">{{ $e->name }}</h3>
                <p style="margin: 8px 0 0; font-weight: 600;">{{ tgl($e->event_date, 'l, j F Y') }}</p>
                <p class="muted" style="margin: 0;">{{ $e->time_label }}</p>
                <p style="margin: 12px 0 0; font-weight: 600;">{{ $e->venue_name }}</p>
                @if ($e->address)<p class="muted" style="margin: 0; font-size: 14px;">{{ $e->address }}</p>@endif
            </div>
        @empty
            <p class="muted">Detail acara akan segera diumumkan.</p>
        @endforelse
    </div>
</section>
