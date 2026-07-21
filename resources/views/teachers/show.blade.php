@extends('layouts.app')

@section('title', 'Teacher Profile')
@section('header', 'Teacher Profile')

@section('content')
    <x-page-header title="{{ $teacher->full_name }}" subtitle="Employee #{{ $teacher->employee_number }}">
        <x-slot:actions>
            <a href="{{ route('teachers.edit', $teacher) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Edit</a>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-sm font-semibold text-slate-700">Details</h3>
            <dl class="space-y-3 text-sm">
                @php
                    $rows = [
                        'Gender' => ucfirst($teacher->gender),
                        'Phone' => $teacher->phone ?? '—',
                        'Qualification' => $teacher->qualification ?? '—',
                        'Specialization' => $teacher->specialization ?? '—',
                        'Date Joined' => $teacher->date_joined?->format('d M Y') ?? '—',
                        'Address' => $teacher->address ?? '—',
                        'Login Account' => $teacher->user?->email ?? 'Not linked',
                        'Status' => ucfirst($teacher->status),
                    ];
                @endphp
                @foreach ($rows as $label => $value)
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">{{ $label }}</dt><dd class="text-right font-medium text-slate-700">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h3 class="mb-4 text-sm font-semibold text-slate-700">Assigned Classes & Subjects</h3>
            <table class="w-full text-sm">
                <thead><tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                    <th class="pb-2">Class</th><th class="pb-2">Subject</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($teacher->classSubjects as $cs)
                        <tr>
                            <td class="py-2 font-medium text-slate-700">{{ $cs->schoolClass?->name ?? '—' }}</td>
                            <td class="py-2 text-slate-500">{{ $cs->subject?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-center text-slate-400">No assignments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <h3 class="mb-3 mt-6 text-sm font-semibold text-slate-700">Recent Attendance</h3>
            <table class="w-full text-sm">
                <thead><tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                    <th class="pb-2">Date</th><th class="pb-2">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($teacher->attendances->sortByDesc('attendance_date')->take(5) as $att)
                        <tr>
                            <td class="py-2 text-slate-500">{{ $att->attendance_date->format('d M Y') }}</td>
                            <td class="py-2 capitalize text-slate-700">{{ $att->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-center text-slate-400">No attendance records.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
