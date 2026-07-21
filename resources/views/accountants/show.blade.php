@extends('layouts.app')

@section('title', 'Accountant Profile')
@section('header', 'Accountant Profile')

@section('content')
    <x-page-header title="{{ $accountant->full_name }}" subtitle="Employee #{{ $accountant->employee_number }}">
        <x-slot:actions>
            <a href="{{ route('accountants.edit', $accountant) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Edit</a>
        </x-slot:actions>
    </x-page-header>

    <div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <dl class="space-y-3 text-sm">
            @php
                $rows = [
                    'Gender' => ucfirst($accountant->gender),
                    'Phone' => $accountant->phone ?? '—',
                    'Date Joined' => $accountant->date_joined?->format('d M Y') ?? '—',
                    'Address' => $accountant->address ?? '—',
                    'Login Account' => $accountant->user?->email ?? 'Not linked',
                    'Status' => ucfirst($accountant->status),
                ];
            @endphp
            @foreach ($rows as $label => $value)
                <div class="flex justify-between gap-4 border-b border-slate-50 pb-2 last:border-0"><dt class="text-slate-500">{{ $label }}</dt><dd class="text-right font-medium text-slate-700">{{ $value }}</dd></div>
            @endforeach
        </dl>
    </div>
@endsection
