@php $class ??= null; @endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form.input label="Class Name" name="name" :value="$class?->name" required />
    <x-form.input label="Level" name="level" :value="$class?->level" />

    <x-form.input label="Academic Year" name="academic_year" :value="$class?->academic_year ?? date('Y')" required />
    <x-form.select label="Class Teacher" name="class_teacher_id">
        <option value="">— None —</option>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected(old('class_teacher_id', $class?->class_teacher_id) == $teacher->id)>{{ $teacher->full_name }}</option>
        @endforeach
    </x-form.select>

    <div class="sm:col-span-2">
        <x-form.textarea label="Description" name="description" :value="$class?->description" />
    </div>
</div>
