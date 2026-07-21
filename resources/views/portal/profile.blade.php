@extends('layouts.app')

@section('title', 'My Profile')
@section('header', 'My Profile')

@section('content')
    <x-page-header title="My Profile" subtitle="Your admission and personal details." />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 text-center shadow-sm">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-indigo-600 text-2xl font-bold text-white">
                {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
            </div>
            <h3 class="mt-3 text-lg font-semibold text-slate-800">{{ $student->full_name }}</h3>
            <p class="text-sm text-slate-500">{{ $student->schoolClass?->name ?? 'No class' }}</p>
            <p class="mt-1 font-mono text-xs text-slate-400">{{ $student->admission_number }}</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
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
                        'Status' => ucfirst($student->status),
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
    </div>
@endsection
