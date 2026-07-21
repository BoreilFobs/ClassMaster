@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('header', 'Student Dashboard')

@section('content')
    @php
        $attendanceStatuses = [
            'present' => ['label' => 'Present', 'dot' => 'bg-emerald-500'],
            'absent' => ['label' => 'Absent', 'dot' => 'bg-rose-500'],
            'late' => ['label' => 'Late', 'dot' => 'bg-amber-500'],
            'excused' => ['label' => 'Excused', 'dot' => 'bg-sky-500'],
        ];
        $attendanceTotal = collect($attendanceSummary)->sum();
        $feeProgress = $totalRequired > 0 ? min(100, round(($totalPaid / $totalRequired) * 100)) : 100;
    @endphp

    <x-page-header title="Student Hub" subtitle="Your profile, attendance, fees, and results brought together in one modern view." eyebrow="Student">
        @if ($student)
            <x-slot:actions>
                <a href="{{ route('portal.results') }}" class="dashboard-action-primary">View Results</a>
                <a href="{{ route('portal.fees') }}" class="dashboard-action-secondary">Fee History</a>
            </x-slot:actions>
        @endif
    </x-page-header>

    @unless ($student)
        <div class="rounded-lg border border-amber-200/80 bg-amber-50/90 px-4 py-3 text-sm font-medium text-amber-800 shadow-sm backdrop-blur">
            Your account is not linked to a student profile yet. Please contact the administrator.
        </div>
    @else
        <section class="dashboard-hero mb-6 grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-200">Hello {{ auth()->user()->name }}</p>
                <h2 class="mt-3 max-w-3xl text-3xl font-black tracking-tight text-white sm:text-4xl">
                    {{ $student->full_name }} is in {{ $student->schoolClass?->name ?? 'No class assigned' }}.
                </h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                    Track your academic standing, payment status, and attendance without leaving your portal.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('portal.profile') }}" class="dashboard-hero-link">Profile</a>
                    <a href="{{ route('portal.attendance') }}" class="dashboard-hero-link">Attendance</a>
                    <a href="{{ route('portal.results') }}" class="dashboard-hero-link">Results</a>
                </div>
            </div>
            <div class="dashboard-hero-panel">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-white">Fee Progress</p>
                    <span class="rounded-full bg-cyan-400/[0.15] px-3 py-1 text-xs font-bold text-cyan-200">{{ $feeProgress }}%</span>
                </div>
                <meter class="dashboard-meter mt-5" min="0" max="100" value="{{ $feeProgress }}">{{ $feeProgress }}%</meter>
                <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-slate-400">Paid</dt>
                        <dd class="mt-1 font-bold text-white">{{ number_format($totalPaid, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400">Balance</dt>
                        <dd class="mt-1 font-bold {{ $balance > 0 ? 'text-rose-200' : 'text-emerald-200' }}">{{ number_format($balance, 2) }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Admission #" :value="$student->admission_number" sub="Student identity" color="indigo">ID</x-stat-card>
            <x-stat-card label="Class" :value="$student->schoolClass?->name ?? '—'" sub="Current placement" color="sky">CL</x-stat-card>
            <x-stat-card label="Fees Paid" :value="number_format($totalPaid, 2)" sub="Total received" color="emerald">FP</x-stat-card>
            <x-stat-card label="Balance" :value="number_format($balance, 2)" sub="Outstanding amount" :color="$balance > 0 ? 'rose' : 'emerald'">BL</x-stat-card>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="dashboard-panel p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Presence</p>
                        <h3 class="mt-1 text-base font-bold text-slate-900">Attendance Summary</h3>
                    </div>
                    <a href="{{ route('portal.attendance') }}" class="dashboard-text-link">View full</a>
                </div>
                <div class="space-y-4">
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

            <div class="dashboard-panel p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Academics</p>
                        <h3 class="mt-1 text-base font-bold text-slate-900">Recent Results</h3>
                    </div>
                    <a href="{{ route('portal.results') }}" class="dashboard-text-link">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="dashboard-table w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                                <th class="pb-2">Subject</th>
                                <th class="pb-2">Exam</th>
                                <th class="pb-2 text-right">Score</th>
                                <th class="pb-2 text-right">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse ($recentMarks as $mark)
                                <tr>
                                    <td class="py-2 text-slate-700">{{ $mark->subject?->name }}</td>
                                    <td class="py-2 text-slate-500">{{ $mark->exam?->name }}</td>
                                    <td class="py-2 text-right text-slate-600">{{ rtrim(rtrim(number_format($mark->marks_obtained, 2), '0'), '.') }}/{{ rtrim(rtrim(number_format($mark->total_marks, 2), '0'), '.') }}</td>
                                    <td class="py-2 text-right font-semibold text-indigo-600">{{ $mark->grade }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center text-slate-400">No results yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endunless
@endsection
