@extends('layouts.app')

@section('title', 'Financial Report')
@section('header', 'Financial Report')

@section('content')
    <x-page-header title="Financial Report" subtitle="Student balances and collection summary." />

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-500">Filter by class</label>
            <select name="class_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Classes</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Apply</button>
        <button type="button" onclick="window.print()" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Print</button>
    </form>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Required" :value="number_format($summary['total_required'], 2)" color="indigo" />
        <x-stat-card label="Total Paid" :value="number_format($summary['total_paid'], 2)" color="emerald" />
        <x-stat-card label="Total Outstanding" :value="number_format($summary['total_balance'], 2)" color="rose" />
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3 text-right">Required</th>
                        <th class="px-4 py-3 text-right">Paid</th>
                        <th class="px-4 py-3 text-right">Balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $row['student']->full_name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $row['student']->schoolClass?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right text-slate-600">{{ number_format($row['required'], 2) }}</td>
                            <td class="px-4 py-3 text-right text-emerald-600">{{ number_format($row['paid'], 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $row['balance'] > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ number_format($row['balance'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
