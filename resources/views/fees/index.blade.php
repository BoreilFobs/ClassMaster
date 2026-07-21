@extends('layouts.app')

@section('title', 'Payments')
@section('header', 'Fee Payments')

@section('content')
    <x-page-header title="Fee Payments" subtitle="All recorded payments.">
        <x-slot:actions>
            <a href="{{ route('fees.report') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Financial Report</a>
            <a href="{{ route('fees.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ Record Payment</a>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
        Total collected (all time): <span class="font-bold">{{ number_format($totalCollected, 2) }}</span>
    </div>

    <form method="GET" class="mb-4 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Receipt or student…" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
        <select name="class_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <select name="payment_method" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Methods</option>
            @foreach (['cash', 'mobile_money', 'bank_transfer', 'other'] as $m)
                <option value="{{ $m }}" @selected(request('payment_method') === $m)>{{ ucwords(str_replace('_', ' ', $m)) }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <div class="sm:col-span-6">
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
            <a href="{{ route('fees.index') }}" class="ml-2 text-sm text-slate-500 hover:underline">Reset</a>
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Receipt</th>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Method</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $payment->receipt_number }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $payment->student?->full_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $payment->feeCategory?->name ?? 'General' }}</td>
                            <td class="px-4 py-3 capitalize text-slate-500">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $payment->payment_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-emerald-600">{{ number_format($payment->amount_paid, 2) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2 text-xs font-medium">
                                    <a href="{{ route('fees.receipt', $payment) }}" class="text-indigo-600 hover:underline">Receipt</a>
                                    <form method="POST" action="{{ route('fees.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No payments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>
@endsection
