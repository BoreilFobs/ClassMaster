@extends('layouts.app')

@section('title', 'Record Attendance')
@section('header', 'Record Attendance')

@section('content')
    <x-page-header title="Record Attendance" subtitle="Mark daily attendance for students or staff." />

    <div class="mb-5 flex gap-2">
        <a href="{{ route('attendance.create', ['attendance_type' => 'student', 'attendance_date' => $date]) }}"
           class="rounded-lg px-4 py-2 text-sm font-medium {{ $type === 'student' ? 'bg-indigo-600 text-white' : 'border border-slate-300 text-slate-600 hover:bg-slate-50' }}">Student Attendance</a>
        <a href="{{ route('attendance.create', ['attendance_type' => 'teacher', 'attendance_date' => $date]) }}"
           class="rounded-lg px-4 py-2 text-sm font-medium {{ $type === 'teacher' ? 'bg-indigo-600 text-white' : 'border border-slate-300 text-slate-600 hover:bg-slate-50' }}">Staff Attendance</a>
    </div>

    @if ($type === 'teacher')
        <form method="POST" action="{{ route('attendance.staff') }}" class="max-w-2xl">
            @csrf
            <div class="grid grid-cols-1 gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2">
                <x-form.select label="Teacher" name="teacher_id" required>
                    <option value="">Select teacher…</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                    @endforeach
                </x-form.select>
                <x-form.input label="Date" name="attendance_date" type="date" :value="$date" required />
                <x-form.select label="Status" name="status" required>
                    @foreach (['present', 'absent', 'late', 'excused'] as $s)
                        <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                    @endforeach
                </x-form.select>
                <x-form.input label="Remarks" name="remarks" />
            </div>
            <div class="mt-5">
                <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Save Staff Attendance</button>
            </div>
        </form>
    @else
        <form method="GET" action="{{ route('attendance.create') }}" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <input type="hidden" name="attendance_type" value="student">
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-500">Date</label>
                <input type="date" name="attendance_date" value="{{ $date }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-500">Class</label>
                <select name="class_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select class…</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected($selectedClassId == $class->id)>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Load Students</button>
        </form>

        @if ($selectedClassId)
            @if ($students->isEmpty())
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">No active students in this class.</div>
            @else
                <form method="POST" action="{{ route('attendance.store') }}">
                    @csrf
                    <input type="hidden" name="attendance_date" value="{{ $date }}">
                    <input type="hidden" name="class_id" value="{{ $selectedClassId }}">

                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                                <tr>
                                    <th class="px-4 py-3">Student</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($students as $i => $student)
                                    @php $current = $existing->get($student->id)?->status ?? 'present'; @endphp
                                    <tr>
                                        <td class="px-4 py-2 font-medium text-slate-700">
                                            {{ $student->full_name }}
                                            <input type="hidden" name="records[{{ $i }}][student_id]" value="{{ $student->id }}">
                                        </td>
                                        <td class="px-4 py-2">
                                            <select name="records[{{ $i }}][status]" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                                @foreach (['present', 'absent', 'late', 'excused'] as $s)
                                                    <option value="{{ $s }}" @selected($current === $s)>{{ ucfirst($s) }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="text" name="records[{{ $i }}][remarks]" value="{{ $existing->get($student->id)?->remarks }}" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-5">
                        <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Save Attendance</button>
                    </div>
                </form>
            @endif
        @else
            <div class="rounded-lg border border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-400 shadow-sm">
                Select a date and class above to begin.
            </div>
        @endif
    @endif
@endsection
