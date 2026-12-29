@props(['label', 'value', 'delta' => null, 'suffix' => 'dari bulan lalu'])
<div class="card p-5">
    <div class="text-sm text-slate-500">{{ $label }}</div>
    <div class="mt-3 text-3xl font-bold text-slate-900">{{ $value }}</div>
    @if ($delta !== null)
        <div class="mt-4 text-xs"><span class="font-semibold {{ str_starts_with((string) $delta, '-') ? 'text-red-600' : 'text-emerald-700' }}">{{ $delta }}</span> <span class="text-slate-500">{{ $suffix }}</span></div>
    @endif
</div>
