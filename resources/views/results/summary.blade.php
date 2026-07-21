@extends('layouts.app')

@section('title', 'Class Summary')
@section('header', 'Class Performance Summary')

@section('content')
    <x-page-header title="Class Performance Summary" subtitle="Average scores and ranking for a class in an exam." />

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <select name="class_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Select Class…</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <select name="exam_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Select Exam…</option>
            @foreach ($exams as $exam)
                <option value="{{ $exam->id }}" @selected(request('exam_id') == $exam->id)>{{ $exam->name }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Generate</button>
        @if ($schoolClass && $exam)
            <button type="button" onclick="window.print()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Print</button>
        @endif
    </form>

    @if ($schoolClass && $exam)
        <div class="mb-4 rounded-xl border border-indigo-200 bg-indigo-50 px-5 py-3 text-sm text-indigo-800">
            <span class="font-semibold">{{ $schoolClass->name }}</span> · {{ $exam->name }} ({{ $exam->academic_year }})
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Rank</th>
                            <th class="px-4 py-3">Student</th>
                            <th class="px-4 py-3 text-center">Subjects</th>
                            <th class="px-4 py-3 text-right">Average %</th>
                            <th class="px-4 py-3 text-center">Grade</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Report</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rows as $index => $row)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $row['student']->full_name }}</td>
                                <td class="px-4 py-3 text-center text-slate-500">{{ $row['subjects_count'] }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-700">{{ number_format($row['average'], 2) }}</td>
                                <td class="px-4 py-3 text-center"><span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-600">{{ $row['grade'] }}</span></td>
                                <td class="px-4 py-3 text-center"><span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $row['status'] === 'Pass' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">{{ $row['status'] }}</span></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('report-cards.show', ['student' => $row['student'], 'exam_id' => $exam->id]) }}" class="text-xs font-medium text-indigo-600 hover:underline">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No students in this class.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
