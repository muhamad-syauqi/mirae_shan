@props(['dark' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 text-2xl']) }}>
    @if ($dark)
        <img src="{{ asset('images/brand/mirae-logo.png') }}" alt="Mirae.shan" style="height:2.2em;width:auto">
    @else
        <img src="{{ asset('images/brand/mirae-mark.png') }}" alt="" style="height:1.7em;width:auto">
        <span class="font-serif tracking-wide text-white">Mirae.shan</span>
    @endif
</span>