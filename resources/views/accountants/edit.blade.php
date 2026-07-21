@extends('layouts.app')

@section('title', 'Edit Accountant')
@section('header', 'Edit Accountant')

@section('content')
    <x-page-header title="Edit Accountant" subtitle="Update {{ $accountant->full_name }}'s record." />

    <form method="POST" action="{{ route('accountants.update', $accountant) }}" class="max-w-4xl">
        @csrf @method('PUT')
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('accountants._form')
        </div>
        <div class="mt-5 flex items-center gap-3">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Update Accountant</button>
            <a href="{{ route('accountants.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection
