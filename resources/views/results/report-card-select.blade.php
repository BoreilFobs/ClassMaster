@extends('layouts.app')

@section('title', 'Report Cards')
@section('header', 'Report Cards')

@section('content')
    <x-page-header title="Generate Report Card" subtitle="Choose a student and exam to produce a report card." />

    <form method="GET" action="{{ route('report-cards.show', ':student') }}" id="rcForm" class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
          onsubmit="event.preventDefault(); const s=document.getElementById('student').value; if(!s){alert('Select a student');return;} window.location='{{ url('report-cards') }}/'+s+'?exam_id='+document.getElementById('exam').value;">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Student</label>
                <select id="student" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select student…</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->full_name }} ({{ $student->admission_number }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Exam</label>
                <select id="exam" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select exam…</option>
                    @foreach ($exams as $exam)
                        <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="mt-5 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Generate Report Card</button>
    </form>
@endsection
