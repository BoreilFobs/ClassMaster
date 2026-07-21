@extends('layouts.app')

@section('title', 'My Attendance')
@section('header', 'My Attendance')

@section('content')
    <x-page-header title="My Attendance" subtitle="Your attendance record." />

    <div class="mb-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
        @php $cards = ['present' => 'emerald', 'absent' => 'rose', 'late' => 'amber', 'excused' => 'sky']; @endphp
        @foreach ($cards as $status => $color)
            <x-stat-card :label="ucfirst($status)" :value="$summary[$status] ?? 0" :color="$color" />
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $badge = ['present' => 'bg-emerald-50 text-emerald-600', 'absent' => 'bg-rose-50 text-rose-600', 'late' => 'bg-amber-50 text-amber-600', 'excused' => 'bg-sky-50 text-sky-600']; @endphp
                    @forelse ($records as $record)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-500">{{ $record->attendance_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $record->schoolClass?->name ?? '—' }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $badge[$record->status] ?? 'bg-slate-100 text-slate-500' }}">{{ ucfirst($record->status) }}</span></td>
                            <td class="px-4 py-3 text-slate-400">{{ $record->remarks ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">No attendance records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $records->links() }}</div>
@endsection
