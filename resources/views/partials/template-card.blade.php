<a href="{{ route('templates.show', $template) }}" class="group card block overflow-hidden transition hover:shadow-lg">
    <div class="relative"><x-thumb :template="$template" class="h-56" />
        @if ($template->is_premium)<span class="absolute right-3 top-3 rounded-full bg-gold-600 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white">Premium</span>@endif
    </div>
    <div class="p-4">
        <div class="font-semibold text-slate-900 group-hover:text-gold-700">{{ $template->name }}</div>
        <div class="mt-1 text-xs text-slate-500">{{ $template->tagline }} &bull; {{ $template->section_count }} Section</div>
    </div>
</a>
