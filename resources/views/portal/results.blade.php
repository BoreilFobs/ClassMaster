@extends('layouts.app')

@section('title', 'My Results')
@section('header', 'My Results')

@section('content')
    <x-page-header title="My Results" subtitle="Your marks and report cards by exam." />

    @forelse ($exams as $exam)
        @php
            $examMarks = $marks->get($exam->id) ?? collect();
            $average = $examMarks->isNotEmpty() ? round($examMarks->avg(fn ($m) => $m->percentage()), 2) : 0;
        @endphp
        <div class="mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-5 py-3">
                <div>
                    <h3 class="text-sm font-semibold text-slate-700">{{ $exam->name }}</h3>
                    <p class="text-xs text-slate-400">{{ $exam->term }} · {{ $exam->academic_year }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-xs text-slate-400">Average</p>
                        <p class="font-bold text-slate-700">{{ number_format($average, 2) }}%</p>
                    </div>
                    <a href="{{ route('report-cards.show', ['student' => $student, 'exam_id' => $exam->id]) }}"
                       class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">Report Card</a>
                </div>
            </div>
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-5 py-2">Subject</th>
                        <th class="px-5 py-2 text-right">Score</th>
                        <th class="px-5 py-2 text-center">Grade</th>
                        <th class="px-5 py-2">Remark</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($examMarks as $mark)
                        <tr>
                            <td class="px-5 py-2 font-medium text-slate-700">{{ $mark->subject?->name }}</td>
                            <td class="px-5 py-2 text-right text-slate-600">{{ rtrim(rtrim(number_format($mark->marks_obtained, 2), '0'), '.') }} / {{ rtrim(rtrim(number_format($mark->total_marks, 2), '0'), '.') }}</td>
                            <td class="px-5 py-2 text-center"><span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-600">{{ $mark->grade }}</span></td>
                            <td class="px-5 py-2 text-slate-500">{{ $mark->remark }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div class="rounded-lg border border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-400 shadow-sm">
            No results have been published yet.
        </div>
    @endforelse
@endsection
