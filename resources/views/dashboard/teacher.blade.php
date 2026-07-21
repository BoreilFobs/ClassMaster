@extends('layouts.app')

@section('title', 'Teacher Dashboard')
@section('header', 'Teacher Dashboard')

@section('content')
    <x-page-header title="Teaching Studio" subtitle="Your assignments, active exams, and marking shortcuts in one calm workspace." eyebrow="Teacher">
        <x-slot:actions>
            <a href="{{ route('results.create') }}" class="dashboard-action-primary">Enter Marks</a>
            <a href="{{ route('attendance.create') }}" class="dashboard-action-secondary">Record Attendance</a>
        </x-slot:actions>
    </x-page-header>

    @unless ($teacher)
        <div class="mb-6 rounded-lg border border-amber-200/80 bg-amber-50/90 px-4 py-3 text-sm font-medium text-amber-800 shadow-sm backdrop-blur">
            Your account is not yet linked to a teacher profile. Please contact the administrator.
        </div>
    @endunless

    <section class="dashboard-hero mb-6 grid grid-cols-1 gap-5 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-200">Welcome back</p>
            <h2 class="mt-3 max-w-3xl text-3xl font-black tracking-tight text-white sm:text-4xl">
                {{ auth()->user()->name }}, your classroom workflow is ready.
            </h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                Jump into marks, review summaries, or prepare attendance without digging through the menu.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('results.summary') }}" class="dashboard-hero-link">Class Summary</a>
                <a href="{{ route('report-cards.index') }}" class="dashboard-hero-link">Report Cards</a>
                <a href="{{ route('results.index') }}" class="dashboard-hero-link">Browse Results</a>
            </div>
        </div>
        <div class="dashboard-hero-panel">
            <p class="text-sm font-semibold text-white">Current Load</p>
            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-white/10 p-3">
                    <p class="text-xs text-slate-400">Classes</p>
                    <p class="mt-1 text-2xl font-black text-white">{{ number_format($stats['classes']) }}</p>
                </div>
                <div class="rounded-lg bg-white/10 p-3">
                    <p class="text-xs text-slate-400">Students</p>
                    <p class="mt-1 text-2xl font-black text-white">{{ number_format($stats['students']) }}</p>
                </div>
            </div>
            <p class="mt-5 text-xs leading-5 text-slate-400">Marks entered so far: <span class="font-bold text-amber-200">{{ number_format($stats['marks_entered']) }}</span></p>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="My Classes" :value="number_format($stats['classes'])" sub="Assigned rooms" color="indigo">CL</x-stat-card>
        <x-stat-card label="My Subjects" :value="number_format($stats['subjects'])" sub="Teaching areas" color="sky">SB</x-stat-card>
        <x-stat-card label="My Students" :value="number_format($stats['students'])" sub="Learners covered" color="emerald">ST</x-stat-card>
        <x-stat-card label="Marks Entered" :value="number_format($stats['marks_entered'])" sub="Recorded scores" color="amber">MK</x-stat-card>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="dashboard-panel p-5 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Assignments</p>
                    <h3 class="mt-1 text-base font-bold text-slate-900">Classes & Subjects</h3>
                </div>
                <a href="{{ route('results.create') }}" class="dashboard-text-link">Start marking</a>
            </div>
            <div class="overflow-x-auto">
                <table class="dashboard-table w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                            <th class="pb-2">Class</th>
                            <th class="pb-2">Subject</th>
                            <th class="pb-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($classSubjects as $cs)
                            <tr>
                                <td class="py-2 font-medium text-slate-700">{{ $cs->schoolClass?->name ?? '—' }}</td>
                                <td class="py-2 text-slate-500">{{ $cs->subject?->name ?? '—' }}</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('results.create', ['class_id' => $cs->class_id, 'subject_id' => $cs->subject_id]) }}"
                                       class="dashboard-text-link text-xs">Enter Marks</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-400">No assignments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-panel p-5">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Assessments</p>
            <h3 class="mt-1 text-base font-bold text-slate-900">Active Exams</h3>
            <ul class="space-y-3">
                @forelse ($recentExams as $exam)
                    <li class="rounded-lg border border-slate-100 bg-slate-50/70 px-3 py-3">
                        <p class="text-sm font-medium text-slate-700">{{ $exam->name }}</p>
                        <p class="text-xs text-slate-400">{{ $exam->term }} · {{ $exam->academic_year }}</p>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-slate-400">No active exams.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <a href="{{ route('attendance.create') }}" class="dashboard-quick-card">
            <span>01</span>
            <strong>Take attendance</strong>
            <small>Mark the day cleanly for students or staff.</small>
        </a>
        <a href="{{ route('results.summary') }}" class="dashboard-quick-card">
            <span>02</span>
            <strong>Review class performance</strong>
            <small>Compare averages and ranking by exam.</small>
        </a>
        <a href="{{ route('report-cards.index') }}" class="dashboard-quick-card">
            <span>03</span>
            <strong>Prepare report cards</strong>
            <small>Generate student report cards when marks are ready.</small>
        </a>
    </div>
@endsection
