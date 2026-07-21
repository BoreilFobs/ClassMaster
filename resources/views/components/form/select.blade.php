@props(['label', 'name', 'required' => false])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold text-slate-700">
        {{ $label }} @if ($required)<span class="text-rose-500">*</span>@endif
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'w-full rounded-lg border bg-white/90 px-3 py-2.5 text-sm text-slate-800 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 ' . ($errors->has($name) ? 'border-rose-400' : 'border-slate-300')]) }}
    >
        {{ $slot }}
    </select>
    @error($name)
        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
    @enderror
</div>
