@extends('layouts.app')

@section('title', 'Accountant Dashboard')
@section('header', 'Accountant Dashboard')

@section('content')
    @php
        $collectionBase = $stats['total_payments'] + $pendingBalance;
        $collectionRate = $collectionBase > 0 ? round(($stats['total_payments'] / $collectionBase) * 100) : 0;
        $averagePayment = $stats['payments_count'] > 0 ? $stats['total_payments'] / $stats['payments_count'] : 0;
    @endphp

    <x-page-header title="Finance Command Center" subtitle="Fee collection, receipts, and outstanding balances with a clear operational rhythm." eyebrow="Finance">
        <x-slot:actions>
            <a href="{{ route('fees.create') }}" class="dashboard-action-primary">Record Payment</a>
            <a href="{{ route('fees.report') }}" class="dashboard-action-secondary">Financial Report</a>
        </x-slot:actions>
    </x-page-header>

    <section class="dashboard-hero mb-6 grid grid-cols-1 gap-5 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-200">Finance pulse</p>
            <h2 class="mt-3 max-w-3xl text-3xl font-black tracking-tight text-white sm:text-4xl">
                {{ number_format($stats['total_payments'], 2) }} collected across {{ number_format($stats['payments_count']) }} payments.
            </h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                Keep cashflow visible, receipts accessible, and balances easy to chase from a single workspace.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('fees.index') }}" class="dashboard-hero-link">Payments</a>
                <a href="{{ route('fees.create') }}" class="dashboard-hero-link">New Receipt</a>
                <a href="{{ route('fees.report') }}" class="dashboard-hero-link">Balances</a>
            </div>
        </div>
        <div class="dashboard-hero-panel">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-white">Collection Rate</p>
                <span class="rounded-full bg-emerald-400/[0.15] px-3 py-1 text-xs font-bold text-emerald-200">{{ $collectionRate }}%</span>
            </div>
            <meter class="dashboard-meter mt-5" min="0" max="100" value="{{ $collectionRate }}">{{ $collectionRate }}%</meter>
            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                <div>
                    <dt class="text-slate-400">Today</dt>
                    <dd class="mt-1 font-bold text-white">{{ number_format($stats['payments_today'], 2) }}</dd>
                </div>
                <div>
                    <dt class="text-slate-400">Average</dt>
                    <dd class="mt-1 font-bold text-cyan-200">{{ number_format($averagePayment, 2) }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Students" :value="number_format($stats['students'])" sub="Fee accounts" color="indigo">ST</x-stat-card>
        <x-stat-card label="Total Collected" :value="number_format($stats['total_payments'], 2)" sub="All-time receipts" color="emerald">TC</x-stat-card>
        <x-stat-card label="Collected Today" :value="number_format($stats['payments_today'], 2)" sub="Today's intake" color="sky">TD</x-stat-card>
        <x-stat-card label="Pending Balances" :value="number_format($pendingBalance, 2)" sub="Outstanding total" color="rose">PB</x-stat-card>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <a href="{{ route('fees.create') }}" class="dashboard-quick-card">
            <span>01</span>
            <strong>Record a payment</strong>
            <small>Create a receipt and assign it to the correct student account.</small>
        </a>
        <a href="{{ route('fees.index') }}" class="dashboard-quick-card">
            <span>02</span>
            <strong>Audit receipts</strong>
            <small>Filter payments by student, class, date, or method.</small>
        </a>
        <a href="{{ route('fees.report') }}" class="dashboard-quick-card">
            <span>03</span>
            <strong>Review balances</strong>
            <small>See who is paid up and who still has outstanding fees.</small>
        </a>
    </div>

    <div class="dashboard-panel mt-6 p-5">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Receipts</p>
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
                        <th class="pb-2">Method</th>
                        <th class="pb-2">Date</th>
                        <th class="pb-2 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($recentPayments as $payment)
                        <tr>
                            <td class="py-2 font-mono text-xs text-slate-500">
                                <a href="{{ route('fees.receipt', $payment) }}" class="hover:text-indigo-600">{{ $payment->receipt_number }}</a>
                            </td>
                            <td class="py-2 text-slate-700">{{ $payment->student?->full_name ?? '—' }}</td>
                            <td class="py-2 capitalize text-slate-500">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                            <td class="py-2 text-slate-400">{{ $payment->payment_date->format('d M Y') }}</td>
                            <td class="py-2 text-right font-semibold text-emerald-600">{{ number_format($payment->amount_paid, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-slate-400">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
