@php $exam ??= null; @endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form.input label="Exam Name" name="name" :value="$exam?->name" required />
    <x-form.input label="Term" name="term" :value="$exam?->term" />
    <x-form.input label="Academic Year" name="academic_year" :value="$exam?->academic_year ?? date('Y')" required />
    <x-form.select label="Status" name="status" required>
        @foreach (['active', 'inactive'] as $s)
            <option value="{{ $s }}" @selected(old('status', $exam?->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </x-form.select>
    <x-form.input label="Start Date" name="start_date" type="date" :value="$exam?->start_date?->toDateString()" />
    <x-form.input label="End Date" name="end_date" type="date" :value="$exam?->end_date?->toDateString()" />
</div>
