@extends('layouts.app')

@section('title', 'Results')
@section('header', 'Results')

@section('content')
    <x-page-header title="Results / Marks" subtitle="Browse and filter recorded marks.">
        <x-slot:actions>
            <a href="{{ route('results.summary') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Class Summary</a>
            <a href="{{ route('results.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ Enter Marks</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-4 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-4">
        <select name="class_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <select name="exam_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Exams</option>
            @foreach ($exams as $exam)
                <option value="{{ $exam->id }}" @selected(request('exam_id') == $exam->id)>{{ $exam->name }}</option>
            @endforeach
        </select>
        <select name="subject_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Subjects</option>
            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}" @selected(request('subject_id') == $subject->id)>{{ $subject->name }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Subject</th>
                        <th class="px-4 py-3">Exam</th>
                        <th class="px-4 py-3 text-right">Score</th>
                        <th class="px-4 py-3 text-center">Grade</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($marks as $mark)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $mark->student?->full_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $mark->schoolClass?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $mark->subject?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $mark->exam?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right text-slate-600">{{ rtrim(rtrim(number_format($mark->marks_obtained, 2), '0'), '.') }} / {{ rtrim(rtrim(number_format($mark->total_marks, 2), '0'), '.') }}</td>
                            <td class="px-4 py-3 text-center"><span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-600">{{ $mark->grade }}</span></td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('results.destroy', $mark) }}" class="text-right" onsubmit="return confirm('Delete this mark?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No marks found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $marks->links() }}</div>
@endsection
