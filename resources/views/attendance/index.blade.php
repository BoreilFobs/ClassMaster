@extends('layouts.app')

@section('title', 'Attendance')
@section('header', 'Attendance')

@section('content')
    <x-page-header title="Attendance Records" subtitle="View and filter attendance history.">
        <x-slot:actions>
            <a href="{{ route('attendance.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ Record Attendance</a>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
        @php $cards = ['present' => 'emerald', 'absent' => 'rose', 'late' => 'amber', 'excused' => 'sky']; @endphp
        @foreach ($cards as $status => $color)
            <x-stat-card :label="ucfirst($status)" :value="$statusSummary[$status] ?? 0" :color="$color" />
        @endforeach
    </div>

    <form method="GET" class="mb-4 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-5">
        <input type="date" name="date" value="{{ request('date') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="attendance_type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Types</option>
            @foreach (['student', 'teacher', 'staff'] as $t)
                <option value="{{ $t }}" @selected(request('attendance_type') === $t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
        <select name="class_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Status</option>
            @foreach (['present', 'absent', 'late', 'excused'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Remarks</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $badge = ['present' => 'bg-emerald-50 text-emerald-600', 'absent' => 'bg-rose-50 text-rose-600', 'late' => 'bg-amber-50 text-amber-600', 'excused' => 'bg-sky-50 text-sky-600']; @endphp
                    @forelse ($records as $record)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-500">{{ $record->attendance_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 capitalize text-slate-500">{{ $record->attendance_type }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $record->student?->full_name ?? $record->teacher?->full_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $record->schoolClass?->name ?? '—' }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $badge[$record->status] ?? 'bg-slate-100 text-slate-500' }}">{{ ucfirst($record->status) }}</span></td>
                            <td class="px-4 py-3 text-slate-400">{{ $record->remarks ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('attendance.destroy', $record) }}" class="text-right" onsubmit="return confirm('Delete this record?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No attendance records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $records->links() }}</div>
@endsection
