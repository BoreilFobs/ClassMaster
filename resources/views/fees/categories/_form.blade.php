@php $feeCategory ??= null; @endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form.input label="Category Name" name="name" :value="$feeCategory?->name" required />
    <x-form.input label="Amount" name="amount" type="number" step="0.01" :value="$feeCategory?->amount" required />
    <x-form.input label="Academic Year" name="academic_year" :value="$feeCategory?->academic_year ?? date('Y')" required />
    <x-form.select label="Applies To Class" name="class_id">
        <option value="">All classes</option>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected(old('class_id', $feeCategory?->class_id) == $class->id)>{{ $class->name }}</option>
        @endforeach
    </x-form.select>
    <div class="sm:col-span-2"><x-form.textarea label="Description" name="description" :value="$feeCategory?->description" /></div>
</div>
