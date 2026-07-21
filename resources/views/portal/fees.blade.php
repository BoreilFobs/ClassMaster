@extends('layouts.app')

@section('title', 'My Fees')
@section('header', 'My Fees')

@section('content')
    <x-page-header title="My Fees" subtitle="Your fee status and payment history." />

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Required" :value="number_format($totalRequired, 2)" color="indigo" />
        <x-stat-card label="Total Paid" :value="number_format($totalPaid, 2)" color="emerald" />
        <x-stat-card label="Balance" :value="number_format($balance, 2)" :color="$balance > 0 ? 'rose' : 'emerald'" />
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Receipt</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Method</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $payment->receipt_number }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $payment->feeCategory?->name ?? 'General' }}</td>
                            <td class="px-4 py-3 capitalize text-slate-500">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $payment->payment_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-emerald-600">{{ number_format($payment->amount_paid, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
