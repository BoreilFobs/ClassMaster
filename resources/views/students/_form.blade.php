@php $student ??= null; @endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form.input label="Admission Number" name="admission_number" :value="$student?->admission_number" required />
    <x-form.select label="Class" name="class_id">
        <option value="">— Select class —</option>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected(old('class_id', $student?->class_id) == $class->id)>{{ $class->name }}</option>
        @endforeach
    </x-form.select>

    <x-form.input label="First Name" name="first_name" :value="$student?->first_name" required />
    <x-form.input label="Last Name" name="last_name" :value="$student?->last_name" required />

    <x-form.select label="Gender" name="gender" required>
        @foreach (['male', 'female', 'other'] as $g)
            <option value="{{ $g }}" @selected(old('gender', $student?->gender) === $g)>{{ ucfirst($g) }}</option>
        @endforeach
    </x-form.select>
    <x-form.input label="Date of Birth" name="date_of_birth" type="date" :value="$student?->date_of_birth?->toDateString()" />

    <x-form.input label="Place of Birth" name="place_of_birth" :value="$student?->place_of_birth" />
    <x-form.input label="Admission Date" name="admission_date" type="date" :value="$student?->admission_date?->toDateString()" />

    <x-form.input label="Parent / Guardian Name" name="parent_name" :value="$student?->parent_name" />
    <x-form.input label="Parent Phone" name="parent_phone" :value="$student?->parent_phone" />

    <div class="sm:col-span-2">
        <x-form.textarea label="Address" name="address" :value="$student?->address" />
    </div>

    <x-form.select label="Status" name="status" required>
        @foreach (['active', 'inactive'] as $s)
            <option value="{{ $s }}" @selected(old('status', $student?->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </x-form.select>
</div>
