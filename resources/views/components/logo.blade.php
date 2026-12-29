@props(['dark' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-baseline gap-0.5 font-serif text-2xl tracking-wide '.($dark ? 'text-forest-900' : 'text-white')]) }}>
    <svg class="mr-1 h-6 w-6 self-center" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c1.6 2.6 2.4 5 2.2 7.4C16 7.9 18 7.5 20 8c-.4 2.4-2 4.3-4.6 5.2 1.5 1.3 2.4 3.2 2.6 5.3-2.4.2-4.4-.5-6-2-1.600 1.500-3.600 2.200-6 2 .2-2.100 1.100-4 2.600-5.300C5.900 12.300 4.400 10.400 4 8c2-.5 4 0 5.800 1.400C9.600 7 10.400 4.600 12 2Z" opacity=".9"/></svg>Mirae<span class="text-[0.6em]">.</span>shan
</span>
