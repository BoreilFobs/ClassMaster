@extends('layouts.app')

@section('title', 'Student Profile')
@section('header', 'Student Profile')

@section('content')
    <x-page-header title="{{ $student->full_name }}" subtitle="Admission #{{ $student->admission_number }}">
        <x-slot:actions>
            <a href="{{ route('students.edit', $student) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Edit</a>
            <a href="{{ route('fees.create', ['student_id' => $student->id]) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Record Payment</a>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-1">
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-indigo-600 text-2xl font-bold text-white">
                    {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                </div>
                <h3 class="mt-3 text-lg font-semibold text-slate-800">{{ $student->full_name }}</h3>
                <p class="text-sm text-slate-500">{{ $student->schoolClass?->name ?? 'No class' }}</p>
                <span class="mt-2 inline-block rounded-full px-2 py-0.5 text-xs font-medium {{ $student->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">{{ ucfirst($student->status) }}</span>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-3 text-sm font-semibold text-slate-700">Fees</h3>
                @php $balance = $student->feeBalance(); @endphp
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Required</dt><dd class="font-medium text-slate-700">{{ number_format($student->totalFeesRequired(), 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Paid</dt><dd class="font-medium text-emerald-600">{{ number_format($student->totalFeesPaid(), 2) }}</dd></div>
                    <div class="flex justify-between border-t border-slate-100 pt-2"><dt class="text-slate-500">Balance</dt><dd class="font-semibold {{ $balance > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ number_format($balance, 2) }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-semibold text-slate-700">Admission Details</h3>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    @php
                        $details = [
                            'Gender' => ucfirst($student->gender),
                            'Date of Birth' => $student->date_of_birth?->format('d M Y') ?? '—',
                            'Place of Birth' => $student->place_of_birth ?? '—',
                            'Admission Date' => $student->admission_date?->format('d M Y') ?? '—',
                            'Parent / Guardian' => $student->parent_name ?? '—',
                            'Parent Phone' => $student->parent_phone ?? '—',
                            'Address' => $student->address ?? '—',
                            'Login Account' => $student->user?->email ?? 'Not linked',
                        ];
                    @endphp
                    @foreach ($details as $label => $value)
                        <div>
                            <dt class="text-xs uppercase text-slate-400">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-slate-700">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-sm font-semibold text-slate-700">Recent Payments</h3>
                <table class="w-full text-sm">
                    <thead><tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                        <th class="pb-2">Receipt</th><th class="pb-2">Date</th><th class="pb-2 text-right">Amount</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($student->feePayments->take(5) as $payment)
                            <tr>
                                <td class="py-2 font-mono text-xs text-slate-500">{{ $payment->receipt_number }}</td>
                                <td class="py-2 text-slate-500">{{ $payment->payment_date->format('d M Y') }}</td>
                                <td class="py-2 text-right font-semibold text-emerald-600">{{ number_format($payment->amount_paid, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-400">No payments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
