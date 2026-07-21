@extends('layouts.app')

@section('title', 'Enter Marks')
@section('header', 'Enter Marks')

@section('content')
    <x-page-header title="Enter Marks" subtitle="Select a class, subject and exam, then enter scores. Grades are calculated automatically." />

    <form method="GET" action="{{ route('results.create') }}" class="mb-6 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-4">
        <select name="class_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Select Class…</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected($selected['class_id'] == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <select name="subject_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Select Subject…</option>
            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}" @selected($selected['subject_id'] == $subject->id)>{{ $subject->name }}</option>
            @endforeach
        </select>
        <select name="exam_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Select Exam…</option>
            @foreach ($exams as $exam)
                <option value="{{ $exam->id }}" @selected($selected['exam_id'] == $exam->id)>{{ $exam->name }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Load Students</button>
    </form>

    @if ($selected['class_id'] && $selected['subject_id'] && $selected['exam_id'])
        @if ($students->isEmpty())
            <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">No active students found in this class.</div>
        @else
            <form method="POST" action="{{ route('results.store') }}">
                @csrf
                <input type="hidden" name="class_id" value="{{ $selected['class_id'] }}">
                <input type="hidden" name="subject_id" value="{{ $selected['subject_id'] }}">
                <input type="hidden" name="exam_id" value="{{ $selected['exam_id'] }}">

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Student</th>
                                <th class="px-4 py-3 w-32">Marks Obtained</th>
                                <th class="px-4 py-3 w-32">Total Marks</th>
                                <th class="px-4 py-3">Current Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($students as $i => $student)
                                @php $existing = $existingMarks->get($student->id); @endphp
                                <tr>
                                    <td class="px-4 py-2 font-medium text-slate-700">
                                        {{ $student->full_name }}
                                        <input type="hidden" name="marks[{{ $i }}][student_id]" value="{{ $student->id }}">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" step="0.01" min="0" name="marks[{{ $i }}][marks_obtained]"
                                               value="{{ $existing?->marks_obtained ? rtrim(rtrim(number_format($existing->marks_obtained, 2), '0'), '.') : '' }}"
                                               class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="number" step="0.01" min="1" name="marks[{{ $i }}][total_marks]"
                                               value="{{ $existing ? rtrim(rtrim(number_format($existing->total_marks, 2), '0'), '.') : 100 }}"
                                               class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="text-slate-500">{{ $existing?->grade ?? '—' }} {{ $existing?->remark ? '('.$existing->remark.')' : '' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Save Marks</button>
                </div>
            </form>
        @endif
    @else
        <div class="rounded-lg border border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-400 shadow-sm">
            Select a class, subject and exam above to begin entering marks.
        </div>
    @endif
@endsection
