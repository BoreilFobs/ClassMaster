@props(['title', 'subtitle' => null, 'eyebrow' => 'Workspace'])

<div {{ $attributes->merge(['class' => 'dashboard-page-header mb-6 flex flex-col gap-4 rounded-lg border border-white/70 bg-white/80 p-5 shadow-sm backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between']) }}>
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-blue-600">{{ $eyebrow }}</p>
        <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-950">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
