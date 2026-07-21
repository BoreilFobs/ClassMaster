@props(['label', 'value', 'sub' => null, 'color' => 'indigo'])

@php
    $colors = [
        'indigo' => [
            'badge' => 'bg-blue-50 text-blue-700 ring-blue-100',
            'accent' => 'from-blue-600 to-cyan-400',
        ],
        'emerald' => [
            'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
            'accent' => 'from-emerald-500 to-teal-400',
        ],
        'amber' => [
            'badge' => 'bg-amber-50 text-amber-700 ring-amber-100',
            'accent' => 'from-amber-500 to-orange-400',
        ],
        'rose' => [
            'badge' => 'bg-rose-50 text-rose-700 ring-rose-100',
            'accent' => 'from-rose-500 to-pink-400',
        ],
        'sky' => [
            'badge' => 'bg-sky-50 text-sky-700 ring-sky-100',
            'accent' => 'from-sky-500 to-blue-400',
        ],
        'violet' => [
            'badge' => 'bg-slate-100 text-slate-700 ring-slate-200',
            'accent' => 'from-slate-700 to-slate-400',
        ],
    ];
    $badge = $colors[$color] ?? $colors['indigo'];
@endphp

<div {{ $attributes->merge(['class' => 'dashboard-stat-card group relative overflow-hidden rounded-lg border border-white/70 bg-white/[0.85] p-5 shadow-sm backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70']) }}>
    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $badge['accent'] }}"></div>
    <div class="flex items-center justify-between">
        <p class="text-sm font-bold uppercase tracking-[0.14em] text-slate-400">{{ $label }}</p>
        <span class="flex h-10 w-10 items-center justify-center rounded-lg ring-1 {{ $badge['badge'] }}">
            {{ $slot->isEmpty() ? '•' : $slot }}
        </span>
    </div>
    <p class="mt-4 text-3xl font-black tracking-tight text-slate-950">{{ $value }}</p>
    @if ($sub)
        <p class="mt-1 text-xs font-medium text-slate-500">{{ $sub }}</p>
    @endif
</div>
