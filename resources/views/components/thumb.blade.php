@props(['template', 'class' => 'h-48'])
@php
    $c = $template->palette;
    $initials = 'A & S';
@endphp
@if ($template->thumbnail_url)
    <img src="{{ $template->thumbnail_url }}" alt="{{ $template->name }}" class="{{ $class }} w-full object-cover">
@elseif (file_exists(public_path('images/templates/'.$template->slug.'.jpg')))
    <img src="{{ asset('images/templates/'.$template->slug.'.jpg') }}" alt="{{ $template->name }}" class="{{ $class }} w-full object-cover">
@else
    <div class="{{ $class }} relative flex w-full flex-col items-center justify-center overflow-hidden text-center"
         style="background: linear-gradient(160deg, {{ $c }}22, {{ $c }}55 60%, {{ $c }}22);">
        <div class="absolute inset-3 rounded-md border" style="border-color: {{ $c }}66"></div>
        <span class="relative text-[10px] uppercase tracking-[0.3em]" style="color: {{ $c }}">The Wedding Of</span>
        <span class="relative mt-1 font-serif text-3xl" style="color: {{ $c }}">{{ $initials }}</span>
        <span class="relative mt-1 text-[10px] tracking-widest text-slate-500">20 . 05 . 2027</span>
    </div>
@endif
