@php $teacher ??= null; @endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form.input label="Employee Number" name="employee_number" :value="$teacher?->employee_number" required />
    <x-form.select label="Gender" name="gender" required>
        @foreach (['male', 'female', 'other'] as $g)
            <option value="{{ $g }}" @selected(old('gender', $teacher?->gender) === $g)>{{ ucfirst($g) }}</option>
        @endforeach
    </x-form.select>

    <x-form.input label="First Name" name="first_name" :value="$teacher?->first_name" required />
    <x-form.input label="Last Name" name="last_name" :value="$teacher?->last_name" required />

    <x-form.input label="Phone" name="phone" :value="$teacher?->phone" />
    <x-form.input label="Date Joined" name="date_joined" type="date" :value="$teacher?->date_joined?->toDateString()" />

    <x-form.input label="Qualification" name="qualification" :value="$teacher?->qualification" />
    <x-form.input label="Specialization" name="specialization" :value="$teacher?->specialization" />

    <div class="sm:col-span-2">
        <x-form.textarea label="Address" name="address" :value="$teacher?->address" />
    </div>

    <x-form.select label="Status" name="status" required>
        @foreach (['active', 'inactive'] as $s)
            <option value="{{ $s }}" @selected(old('status', $teacher?->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </x-form.select>
</div>
