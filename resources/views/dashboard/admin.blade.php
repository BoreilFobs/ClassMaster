@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header', 'Admin Dashboard')

@section('content')
    @php
        $attendanceStatuses = [
            'present' => ['label' => 'Present', 'dot' => 'bg-emerald-500'],
            'absent' => ['label' => 'Absent', 'dot' => 'bg-rose-500'],
            'late' => ['label' => 'Late', 'dot' => 'bg-amber-500'],
            'excused' => ['label' => 'Excused', 'dot' => 'bg-sky-500'],
        ];
        $attendanceTotal = collect($attendanceSummary)->sum();
        $collectionBase = $stats['total_payments'] + $pendingBalance;
        $collectionRate = $collectionBase > 0 ? round(($stats['total_payments'] / $collectionBase) * 100) : 0;
    @endphp

    <x-page-header title="School Command Center" subtitle="A polished operational snapshot for admissions, academics, attendance, and finance." eyebrow="Admin">
        <x-slot:actions>
            <a href="{{ route('students.create') }}" class="dashboard-action-primary">New Student</a>
            <a href="{{ route('fees.report') }}" class="dashboard-action-secondary">Finance Report</a>
        </x-slot:actions>
    </x-page-header>

    <section class="dashboard-hero mb-6 grid grid-cols-1 gap-5 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-200">Live school pulse</p>
            <h2 class="mt-3 max-w-3xl text-3xl font-black tracking-tight text-white sm:text-4xl">
                {{ number_format($stats['students']) }} students, {{ number_format($stats['teachers']) }} teachers, and {{ number_format($stats['classes']) }} active classes.
            </h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                Review what changed recently, spot attendance movement, and move quickly into the records that need attention.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('attendance.index') }}" class="dashboard-hero-link">Attendance</a>
                <a href="{{ route('results.index') }}" class="dashboard-hero-link">Results</a>
                <a href="{{ route('report-cards.index') }}" class="dashboard-hero-link">Report Cards</a>
            </div>
        </div>
        <div class="dashboard-hero-panel">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-white">Collection Health</p>
                <span class="rounded-full bg-emerald-400/[0.15] px-3 py-1 text-xs font-bold text-emerald-200">{{ $collectionRate }}%</span>
            </div>
            <meter class="dashboard-meter mt-5" min="0" max="100" value="{{ $collectionRate }}">{{ $collectionRate }}%</meter>
            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                <div>
                    <dt class="text-slate-400">Collected</dt>
                    <dd class="mt-1 font-bold text-white">{{ number_format($stats['total_payments'], 2) }}</dd>
                </div>
                <div>
                    <dt class="text-slate-400">Pending</dt>
                    <dd class="mt-1 font-bold text-rose-200">{{ number_format($pendingBalance, 2) }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Students" :value="number_format($stats['students'])" sub="Registered learners" color="indigo">ST</x-stat-card>
        <x-stat-card label="Total Teachers" :value="number_format($stats['teachers'])" sub="Teaching staff" color="sky">TC</x-stat-card>
        <x-stat-card label="Accountants" :value="number_format($stats['accountants'])" sub="Finance staff" color="violet">AC</x-stat-card>
        <x-stat-card label="Classes" :value="number_format($stats['classes'])" sub="Academic groups" color="amber">CL</x-stat-card>
        <x-stat-card label="Subjects" :value="number_format($stats['subjects'])" sub="Curriculum entries" color="emerald">SB</x-stat-card>
        <x-stat-card label="Exams" :value="number_format($stats['exams'])" sub="Assessment cycles" color="rose">EX</x-stat-card>
        <x-stat-card label="Total Payments" :value="number_format($stats['total_payments'], 2)" sub="All-time collection" color="emerald">FC</x-stat-card>
        <x-stat-card label="Pending Balances" :value="number_format($pendingBalance, 2)" sub="Outstanding fees" color="rose">PB</x-stat-card>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="dashboard-panel p-5 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Admissions</p>
                    <h3 class="mt-1 text-base font-bold text-slate-900">Recent Students</h3>
                </div>
                <a href="{{ route('students.index') }}" class="dashboard-text-link">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="dashboard-table w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                            <th class="pb-2">Name</th>
                            <th class="pb-2">Admission #</th>
                            <th class="pb-2">Class</th>
                            <th class="pb-2">Registered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($recentStudents as $student)
                            <tr>
                                <td class="py-2 font-medium text-slate-700">{{ $student->full_name }}</td>
                                <td class="py-2 text-slate-500">{{ $student->admission_number }}</td>
                                <td class="py-2 text-slate-500">{{ $student->schoolClass?->name ?? '—' }}</td>
                                <td class="py-2 text-slate-400">{{ $student->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-slate-400">No students yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-panel p-5">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Today</p>
            <h3 class="mt-1 text-base font-bold text-slate-900">Attendance Mix</h3>
            <p class="mt-1 text-sm text-slate-500">{{ number_format($attendanceTotal) }} entries recorded today.</p>
            <div class="mt-5 space-y-4">
                @foreach ($attendanceStatuses as $status => $meta)
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <span class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <span class="h-2.5 w-2.5 rounded-full {{ $meta['dot'] }}"></span>{{ $meta['label'] }}
                            </span>
                            <span class="text-sm font-bold text-slate-900">{{ $attendanceSummary[$status] ?? 0 }}</span>
                        </div>
                        <meter class="dashboard-meter dashboard-meter-light" min="0" max="{{ max($attendanceTotal, 1) }}" value="{{ $attendanceSummary[$status] ?? 0 }}">{{ $attendanceSummary[$status] ?? 0 }}</meter>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="dashboard-panel p-5">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Finance</p>
                    <h3 class="mt-1 text-base font-bold text-slate-900">Recent Payments</h3>
                </div>
                <a href="{{ route('fees.index') }}" class="dashboard-text-link">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="dashboard-table w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                            <th class="pb-2">Receipt</th>
                            <th class="pb-2">Student</th>
                            <th class="pb-2 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($recentPayments as $payment)
                            <tr>
                                <td class="py-2 font-mono text-xs text-slate-500">{{ $payment->receipt_number }}</td>
                                <td class="py-2 text-slate-700">{{ $payment->student?->full_name ?? '—' }}</td>
                                <td class="py-2 text-right font-semibold text-emerald-600">{{ number_format($payment->amount_paid, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-400">No payments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-panel p-5">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Academics</p>
                    <h3 class="mt-1 text-base font-bold text-slate-900">Examination Updates</h3>
                </div>
                <a href="{{ route('exams.index') }}" class="dashboard-text-link">Manage</a>
            </div>
            <ul class="space-y-3">
                @forelse ($recentExams as $exam)
                    <li class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50/70 px-3 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-700">{{ $exam->name }}</p>
                            <p class="text-xs text-slate-400">{{ $exam->term }} · {{ $exam->academic_year }}</p>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $exam->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                            {{ ucfirst($exam->status) }}
                        </span>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-slate-400">No exams yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
